@extends('admin.layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>{{ $pageTitle }}</h1>
        </div>
    </section>

    <div class="section-body">
        <section class="card">
            <div class="card-body">
                <form method="get" class="mb-0">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="input-label" for="trainerRequestFrom">{{ trans('trainer_application.from_date') }}</label>
                                <input type="date" class="text-center form-control" id="trainerRequestFrom" name="from" value="{{ request()->get('from') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="input-label" for="trainerRequestTo">{{ trans('trainer_application.to_date') }}</label>
                                <input type="date" class="text-center form-control" id="trainerRequestTo" name="to" value="{{ request()->get('to') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mt-1">
                                <button type="submit" class="btn btn-primary mt-4">{{ trans('public.search') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>

    @php
        $detailFields = [
            'counrty', 'city', 'professional', 'professional_summary1', 'professional_summary2',
            'basic_skills', 'certification', 'job_title', 'company_name', 'location', 'start_date',
            'end_date', 'brief_description', 'training_expertise', 'types_audiences', 'format',
            'degree', 'university_name', 'location_education', 'start_date_education',
            'end_date_education', 'project', 'languages', 'memberships',
        ];
    @endphp

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped font-14">
                    <thead>
                        <tr>
                            <th class="text-left">{{ trans('trainer_application.fields.full_name') }}</th>
                            <th class="text-left">{{ trans('trainer_application.fields.phone') }}</th>
                            <th class="text-left">{{ trans('trainer_application.fields.email') }}</th>
                            <th class="text-left">{{ trans('trainer_application.details') }}</th>
                            <th class="text-left">{{ trans('trainer_application.submitted_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->full_name ?: '—' }}</td>
                                <td>@if($item->phone)<a href="tel:{{ $item->phone }}" dir="ltr">{{ $item->phone }}</a>@else — @endif</td>
                                <td>@if($item->email)<a href="mailto:{{ $item->email }}">{{ $item->email }}</a>@else — @endif</td>
                                <td>
                                    <details>
                                        <summary>{{ trans('trainer_application.show_details') }}</summary>
                                        <div style="min-width: 260px; white-space: pre-wrap; overflow-wrap: anywhere;">
                                            @if(!empty($item->photo) and str_contains($item->photo, '/'))
                                                <div class="mb-2"><a href="{{ asset('storage/' . $item->photo) }}" target="_blank">{{ trans('trainer_application.show_photo') }}</a></div>
                                            @endif
                                            @foreach($detailFields as $column)
                                                @if(!empty($item->{$column}))
                                                    <div class="mb-1"><strong>{{ trans('trainer_application.fields.' . $column) }}</strong> {{ $item->{$column} }}</div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </details>
                                </td>
                                <td>{{ !empty($item->created_at) ? date('Y-m-d', $item->created_at) : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">{{ trans('trainer_application.no_applications') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection
