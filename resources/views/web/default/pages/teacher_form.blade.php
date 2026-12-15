@extends(getTemplate().'.layouts.app')

@php
    $isAr = app()->getLocale() === 'ar';
    $t = function ($ar, $en) use ($isAr) { return $isAr ? $ar : $en; };
    $oldLevels = (array) old('levels');

    $languageOptions = [
        'English' => $t('الإنجليزية', 'English'),
        'Arabic' => $t('العربية', 'Arabic'),
        'French' => $t('الفرنسية', 'French'),
    ];
    $levelOptions = [
        'Native' => $t('اللغة الأم', 'Native'),
        'Fluent' => $t('طلاقة', 'Fluent'),
        'Intermediate' => $t('متوسط', 'Intermediate'),
        'Beginner' => $t('مبتدئ', 'Beginner'),
    ];
@endphp

@push('styles_top')
<link rel="stylesheet" href="/assets/default/vendors/daterangepicker/daterangepicker.min.css">
<style>
    legend {
        background-color: #0e3274;
        color: #fff;
        padding: 3px 10px;
        border-radius: 5px;
        width: auto;
        max-width: 100%;
        font-size: 16px;
    }
    fieldset {
        display: block;
        min-inline-size: min-content;
        margin-inline: 2px;
        border: 2px groove threedface;
        padding-block: 0.35em 0.625em;
        padding-inline: 0.75em;
    }
</style>
@endpush

@section('content')

<div class="forms-hero position-relative" style="background-image: url('/store/1/default_images/16.jpg')">
    <div class="forms-hero-mask"></div>

    <div class="forms-hero-content container user-select-none position-relative">
        <h1 class="font-36 text-white text-center">{{ trans('home.join_trainer') }}</h1>
    </div>
</div>

<div class="forms-body container bg-white p-20" dir="{{ $isAr ? 'rtl' : 'ltr' }}">

    @if(session('success'))
        <div class="alert alert-success mt-20" role="status">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-20" role="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mt-20">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url(($isAr ? '/ar' : '/en') . '/teacher_form/store') }}" method="post" class="mt-30" enctype="multipart/form-data">
        {{ csrf_field() }}

        <fieldset>
            <legend>{{ $t('المعلومات الشخصية', 'Personal Information') }}</legend>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="input-label">{{ $t('الاسم الكامل', 'Full Name') }} *</label>
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" maxlength="255" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="input-label">{{ $t('الهاتف', 'Phone') }} *</label>
                        <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="100" dir="ltr" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('البريد الإلكتروني', 'Email') }} *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" maxlength="255" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('الدولة', 'Country') }}</label>
                        <input type="text" name="counrty" class="form-control" value="{{ old('counrty') }}" maxlength="200">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('المدينة', 'City') }}</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city') }}" maxlength="200">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="input-label">{{ $t('اللقب المهني', 'Professional Title') }}</label>
                        <input type="text" name="professional" class="form-control" value="{{ old('professional') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="input-label">{{ $t('إرفاق صورة', 'Attach a Photo') }}</label>
                        <input type="file" name="photo" id="photo" class="form-control" accept="image/*"/>
                        <small class="form-text text-muted">{{ $t('الحد الأقصى لحجم الصورة 5 ميغابايت', 'Maximum photo size is 5 MB') }}</small>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('الملخص المهني', 'Professional Summary') }}</legend>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('نظرة عامة موجزة على خبرتك ومهاراتك وقيمتك كمدرب', 'A brief overview of your experience, skills and value as a trainer') }}</label>
                        <textarea rows="4" name="professional_summary1" class="form-control">{{ old('professional_summary1') }}</textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('إبراز المهارات الفريدة', 'Highlight your unique skills') }}</label>
                        <textarea rows="4" name="professional_summary2" class="form-control">{{ old('professional_summary2') }}</textarea>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('المهارات الأساسية', 'Core Skills') }}</legend>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('اكتب من 6 إلى 10 مهارات أساسية', 'List 6 to 10 core skills') }}</label>
                        <textarea rows="4" name="basic_skills" class="form-control">{{ old('basic_skills') }}</textarea>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('الخبرة المهنية', 'Professional Experience') }}</legend>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('المسمى الوظيفي', 'Job Title') }}</label>
                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('اسم الشركة', 'Company Name') }}</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('الموقع', 'Location') }}</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach(['start_date' => $t('تاريخ البدء', 'Start Date'), 'end_date' => $t('تاريخ الانتهاء', 'End Date')] as $dateName => $dateLabel)
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="input-label">{{ $dateLabel }}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i data-feather="calendar" width="18" height="18" class="text-white"></i></span>
                                </div>
                                <input type="text" name="{{ $dateName }}" class="form-control text-center datetimepicker" autocomplete="off" value="{{ old($dateName) }}"/>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('وصف موجز للوظيفة والمسؤوليات', 'Brief description of the role and responsibilities') }}</label>
                        <textarea rows="4" name="brief_description" class="form-control">{{ old('brief_description') }}</textarea>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('الخبرة التدريبية', 'Training Expertise') }}</legend>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('مجالات التخصص (مثل: القيادة، الامتثال، المهارات الشخصية)', 'Areas of specialization (e.g. leadership, compliance, soft skills)') }}</label>
                        <textarea rows="4" name="training_expertise" class="form-control">{{ old('training_expertise') }}</textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('الفئات التي قمت بتدريبها (مثل: المديرون التنفيذيون، المديرون المتوسطون، موظفو المستوى الأول)', 'Audiences you have trained (e.g. executives, middle managers, entry-level staff)') }}</label>
                        <textarea rows="4" name="types_audiences" class="form-control">{{ old('types_audiences') }}</textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('أساليب التدريب (مثل: ورش العمل، الندوات عبر الإنترنت، التعلم الإلكتروني، التعليم المدمج)', 'Delivery formats (e.g. workshops, webinars, e-learning, blended learning)') }}</label>
                        <textarea rows="4" name="format" class="form-control">{{ old('format') }}</textarea>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('التعليم', 'Education') }}</legend>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('الدرجة العلمية', 'Degree') }}</label>
                        <input type="text" name="degree" class="form-control" value="{{ old('degree') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('اسم الجامعة', 'University') }}</label>
                        <input type="text" name="university_name" class="form-control" value="{{ old('university_name') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="input-label">{{ $t('الموقع', 'Location') }}</label>
                        <input type="text" name="location_education" class="form-control" value="{{ old('location_education') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach(['start_date_education' => $t('تاريخ البدء', 'Start Date'), 'end_date_education' => $t('تاريخ الانتهاء', 'End Date')] as $dateName => $dateLabel)
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="input-label">{{ $dateLabel }}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i data-feather="calendar" width="18" height="18" class="text-white"></i></span>
                                </div>
                                <input type="text" name="{{ $dateName }}" class="form-control text-center datetimepicker" autocomplete="off" value="{{ old($dateName) }}"/>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('المشاريع أو برامج التدريب الرئيسية', 'Key Projects or Training Programs') }}</legend>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('اذكر أبرز البرامج التي صممتها أو قدمتها أو أدرتها', 'Highlight the main programs you have designed, delivered or managed') }}</label>
                        <textarea rows="4" name="project" class="form-control">{{ old('project') }}</textarea>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('اللغات', 'Languages') }}</legend>
            <div id="trainerLanguages">
                @foreach(array_slice((array) old('languages', []), 0, 100, true) ?: [''] as $index => $language)
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-group d-block">
                                <span class="input-label">{{ $t('اللغة', 'Language') }}</span>
                                <select name="languages[]" class="form-control">
                                    <option value="">{{ $t('اختر اللغة', 'Select a language') }}</option>
                                    @foreach($languageOptions as $value => $label)
                                        <option value="{{ $value }}" @selected($language === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label class="form-group d-block">
                                <span class="input-label">{{ $t('المستوى', 'Level') }}</span>
                                <select name="levels[]" class="form-control">
                                    <option value="">{{ $t('اختر المستوى', 'Select a level') }}</option>
                                    @foreach($levelOptions as $value => $label)
                                        <option value="{{ $value }}" @selected(($oldLevels[$index] ?? null) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="form-group">
                <button type="button" class="btn" id="addTrainerLanguage"><span class="fa fa-plus-circle"></span> {{ $t('إضافة لغة أخرى', 'Add another language') }}</button>
                <button type="button" class="btn" id="removeTrainerLanguage"><span class="fa fa-minus-circle"></span> {{ $t('حذف آخر لغة', 'Remove last language') }}</button>
            </div>
        </fieldset>

        <fieldset class="mt-20">
            <legend>{{ $t('العضويات المهنية', 'Professional Memberships') }}</legend>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="input-label">{{ $t('اذكر الجمعيات أو الهيئات المهنية التي أنت عضو فيها', 'List the professional associations or bodies you are a member of') }}</label>
                        <textarea rows="4" name="memberships" class="form-control">{{ old('memberships') }}</textarea>
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="d-flex align-items-center justify-content-end mt-30">
            <button type="submit" class="btn btn-primary">{{ $t('إرسال', 'Submit') }}</button>
        </div>
    </form>
</div>

@endsection

@push('scripts_bottom')
<script>
    $(document).ready(function () {
        const languages = $('#trainerLanguages');

        $('#addTrainerLanguage').on('click', function () {
            if (languages.children().length < 100) {
                const row = languages.children().first().clone();
                row.find('select').val('');
                languages.append(row);
            }
        });

        $('#removeTrainerLanguage').on('click', function () {
            if (languages.children().length > 1) {
                languages.children().last().remove();
            }
        });
    });
</script>
<script src="/assets/default/vendors/daterangepicker/daterangepicker.min.js"></script>
<script src="/assets/default/js/parts/forms.min.js"></script>
@endpush
