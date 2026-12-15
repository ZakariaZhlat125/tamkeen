<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\TeacherForm;
use App\Models\FormSubmission;
use App\Models\FormSubmissionItem;
use App\Models\Notification;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class FormsController extends Controller
{

    public function index(Request $request, $url)
    {
        $form = Form::query()->where('url', $url)
            ->where('enable', true)
            ->with([
                'fields' => function ($query) {
                    $query->orderBy('order', 'asc');
                    $query->with([
                        'options' => function ($query) {
                            $query->orderBy('order', 'asc');
                        }
                    ]);
                }
            ])
            ->first();

        if (!empty($form)) {
            $user = auth()->user();

            $data = [
                'pageTitle' => $form->title,
                'form' => $form
            ];

            if (!empty($form->start_date) and $form->start_date > time()) {
                return view('web.default.forms.not_start', $data);
            }

            if (!empty($form->end_date) and $form->end_date < time()) {
                return view('web.default.forms.expired', $data);
            }

            if ($form->enable_login and empty($user)) { // if enable login and user not login
                return view('web.default.forms.please_login', $data);
            }


            $checkAccess = $this->checkAccess($form, $user);
            if (!$checkAccess) {
                return view('web.default.forms.access_denied', $data);
            }

            $showWelcome = false;
            $showTanks = false;
            $hasSubmission = false;

            if (!$form->enable_resubmission and !empty($user)) {
                $submission = FormSubmission::query()->where('form_id', $form->id)
                    ->where('user_id', $user->id)
                    ->first();

                $hasSubmission = !empty($submission);
            }

            if (!$hasSubmission and $form->enable_welcome_message and empty($request->get('fields')) and empty($request->get('tanks'))) {
                $showWelcome = true;
            }

            if ($form->enable_tank_you_message and !empty($request->get('tanks'))) {
                $showTanks = true;
            }

            if ($showWelcome) {
                return view('web.default.forms.welcome', $data);
            }

            if ($showTanks) {
                return view('web.default.forms.tanks', $data);
            }

            if ($hasSubmission) {
                return view('web.default.forms.already_submitted', $data);
            }

            return view('web.default.forms.fields', $data);
        }

        abort(404);
    }

    public function teacherTanks()
    {
        return redirect(app()->getLocale() === 'ar' ? '/ar/teacher' : '/en/teacher');
    }

    public function teacherForm(Request $request)
    {
        $dates = ['start_date', 'end_date', 'start_date_education', 'end_date_education'];
        $textFields = [
            'professional', 'professional_summary1', 'professional_summary2', 'basic_skills',
            'certification', 'brief_description', 'training_expertise', 'types_audiences',
            'format', 'project', 'memberships',
        ];
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'photo' => 'nullable|image|max:5120',
            'counrty' => 'nullable|string|max:200',
            'city' => 'nullable|string|max:200',
            'job_title' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'degree' => 'nullable|string|max:255',
            'university_name' => 'nullable|string|max:255',
            'location_education' => 'nullable|string|max:255',
            'languages' => 'nullable|array|max:100',
            'languages.*' => 'nullable|string|max:50',
            'levels' => 'nullable|array|max:100',
            'levels.*' => 'nullable|string|max:50',
        ] + array_fill_keys($dates, 'nullable|date')
            + array_fill_keys($textFields, 'nullable|string|max:16000'), [], trans('trainer_application.fields'));

        $data = Arr::except($validated, ['photo', 'languages', 'levels']);
        foreach ($dates as $column) {
            if (!empty($data[$column])) {
                $data[$column] = Carbon::parse($data[$column])->toDateTimeString();
            }
        }

        $languages = $validated['languages'] ?? [];
        $levels = $validated['levels'] ?? [];
        $languageItems = [];
        foreach ($languages as $index => $language) {
            if (empty($language)) {
                continue;
            }
            $languageItems[] = !empty($levels[$index]) ? "{$language} ({$levels[$index]})" : $language;
        }
        $data['languages'] = implode(', ', $languageItems);

        $data['branch_id'] = session('branch_id') ?? 1;
        $data['created_at'] = time();

        try {
            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('teacher_form', 'public');
                if ($data['photo'] === false) {
                    throw new \RuntimeException('Unable to store trainer application photo.');
                }
            }

            $application = TeacherForm::create($data);
        } catch (\Throwable $exception) {
            report($exception);

            if (!empty($data['photo'])) {
                rescue(fn () => Storage::disk('public')->delete($data['photo']));
            }

            return back()->withInput()->with('error', trans('trainer_application.submission_failed'));
        }

        try {
            $sent = sendNotification('submit_form_by_users', [
                '[u.name]' => $application->full_name,
                '[form_title]' => trans('home.join_trainer'),
                '[time.date]' => dateTimeFormat($application->created_at, 'j M Y H:i'),
            ], 1);

            if (!$sent) {
                Notification::create([
                    'user_id' => User::getMainAdminId() ?? 1,
                    'title' => trans('trainer_application.notification_title'),
                    'message' => trans('trainer_application.notification_message', ['name' => $application->full_name]),
                    'sender' => Notification::$SystemSender,
                    'type' => 'single',
                    'created_at' => $application->created_at,
                    'branch_id' => $application->branch_id,
                ]);
            }
        } catch (\Throwable $exception) {
            report($exception);
        }

        return $this->teacherTanks()->with('success', trans('trainer_application.submission_success'));
    }

    public function store(Request $request, $url)
    {
        $form = Form::query()->where('url', $url)
            ->where('enable', true)
            ->with([
                'fields' => function ($query) {
                    $query->orderBy('order', 'asc');
                    $query->with([
                        'options' => function ($query) {
                            $query->orderBy('order', 'asc');
                        }
                    ]);
                }
            ])
            ->first();

        if (!empty($form)) {
            $user = auth()->user();



            $checkAccess = $this->checkAccess($form, $user);

            if ($checkAccess) {
                $errors = $this->checkRequiredFields($request, $form);

                if (!empty($errors) and count($errors)) {
                    return back()->withErrors($errors)->withInput($request->all());
                }

                $fieldsData = $request->get('fields');

                $submission = FormSubmission::query()->create([
                    "user_id" => !empty($user) ? $user->id : null,
                    "form_id" => $form->id,
                    "created_at" => time(),
                ]);

                foreach ($fieldsData as $fieldId => $value) {
                    FormSubmissionItem::query()->create([
                        "submission_id" => $submission->id,
                        "form_field_id" => $fieldId,
                        "value" => (is_array($value)) ? json_encode($value) : $value,
                    ]);
                }

                $notifyOptions = [
                    '[u.name]' => !empty($user) ? $user->full_name : trans('update.guest_(not_login)'),
                    '[form_title]' => $form->title,
                    '[time.date]' => dateTimeFormat($submission->created_at, 'j M Y H:i')
                ];

                sendNotification('submit_form_by_users', $notifyOptions, 1);

                $redirectUrl = "/";
                if ($form->enable_tank_you_message) {
                    $redirectUrl = "/forms/{$form->url}?tanks=1";
                }

                $toastData = [
                    'title' => trans('public.request_success'),
                    'msg' => trans('update.the_form_information_has_been_saved_successfully'),
                    'status' => 'success'
                ];

                return redirect($redirectUrl)->with(['toast' => $toastData]);
            }
        }

        abort(404);
    }

    private function checkAccess($form, $user)
    {
        $access = true;

        if ($form->enable_login and !empty($user)) {
            // check user and role and group
            $userGroupsIds = $form->userGroups->pluck('id')->toArray();
            $usersIds = $form->users->pluck('id')->toArray();
            $rolesIds = $form->roles->pluck('id')->toArray();

            if (!empty($userGroupsIds) and count($userGroupsIds)) {
                $currentUserGroup = $user->getUserGroup();

                if (empty($currentUserGroup) or !in_array($currentUserGroup->id, $userGroupsIds)) {
                    $access = false;
                }
            }

            if (!empty($usersIds) and count($usersIds)) {
                if (!in_array($user->id, $usersIds)) {
                    $access = false;
                }
            }

            if (!empty($rolesIds) and count($rolesIds)) {
                if (!in_array($user->role_id, $rolesIds)) {
                    $access = false;
                }
            }

        }

        return $access;
    }

    private function checkRequiredFields(Request $request, $form)
    {
        $errors = [];
        $fieldsData = $request->get('fields');


        foreach ($form->fields as $field) {
            if ($field->required and empty($fieldsData[$field->id])) {
                $errors[$field->id] = trans('validation.required', ['attribute' => $field->title]);
            }
        }

        return $errors;
    }
}
