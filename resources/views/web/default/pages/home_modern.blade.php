@extends(getTemplate() . '.layouts.app')

{{-- الصفحة الرئيسية الحديثة لـ «تمكين»: خلفيات WebGL تفاعلية + أقسام حديثة. التصميم السابق محفوظ في pages/newPage --}}

@php
    $tkLocale = app()->getLocale();
    $tkRtl = !empty($isRtl) || $tkLocale === 'ar';
    $tkBase = '/' . $tkLocale;
    $tkImg = '/home-pi';
    $tkAsset = '/home-tk';
    $tkVer = @filemtime(public_path('home-tk/home-tk.js')) . @filemtime(public_path('home-tk/home-tk.css'));
    $tkEnabled = $homeSections->pluck('name')->toArray();

    $tkContactUrl = $tkBase . '/contact';
    $tkPlanUrl = $tkBase . '/cet-course/plan';

    $tkSteps = [
        ['icon' => 'tk-i-target', 'title' => __('home.plan_step_1')],
        ['icon' => 'tk-i-doc', 'title' => __('home.plan_step_2')],
        ['icon' => 'tk-i-group', 'title' => __('home.plan_step_3')],
        ['icon' => 'tk-i-chart', 'title' => __('home.plan_step_4')],
    ];

    $tkOrgFeatures = [
        ['icon' => 'tk-i-search', 'tag' => __('home.Needs_analysis'), 'text' => __('home.Skills_gap')],
        ['icon' => 'tk-i-layers', 'tag' => __('home.Building_paths'), 'text' => __('home.Designing_customized')],
        ['icon' => 'tk-i-chart', 'tag' => __('home.Impact_measurement'), 'text' => __('home.Detailed_reports')],
    ];

    // الشرائح: صورة اللغة ثم الصورة العامة ثم صورة افتراضية
    $tkBrandImage = asset(ltrim(config('brand.hero_image'), '/'));
    $tkSlides = collect($sliders ?? [])->map(function ($slider) use ($tkLocale, $tkBrandImage) {
        $tr = $slider->translate($tkLocale) ?? $slider->translations->first();
        $image = $tr->image_locale ?? $slider->image ?? null;
        return [
            'eyebrow' => \App\Support\TamkeenBrand::text($slider->title),
            'title' => \App\Support\TamkeenBrand::text($slider->description),
            'hint' => !empty($tr->sub_title) ? \App\Support\TamkeenBrand::text(trim($tr->sub_title)) : null,
            'image' => $image ? asset($image) : $tkBrandImage,
            'b1' => \App\Support\TamkeenBrand::text($slider->button1_title),
            'b1l' => \App\Support\TamkeenBrand::link($slider->button1_link),
            'b2' => \App\Support\TamkeenBrand::text($slider->button2_title),
            'b2l' => \App\Support\TamkeenBrand::link($slider->button2_link),
        ];
    })->filter(fn ($slide) => filled($slide['title']))->values()->prepend([
        'eyebrow' => __('brand.full_name'),
        'title' => __('brand.home_title'),
        'hint' => __('brand.home_description'),
        'image' => $tkBrandImage,
        'b1' => __('home.tk_explore'), 'b1l' => null,
        'b2' => __('home.Contact_us'), 'b2l' => $tkContactUrl,
    ]);
    $tkFirst = $tkSlides->first();

    // الإحصائيات (المخصصة من لوحة التحكم)
    $tkStats = collect();
    if (!empty($homeCustomStatistics) && count($homeCustomStatistics)) {
        $tkStats = collect($homeCustomStatistics)->map(fn ($s) => ['count' => (int) $s->count, 'title' => $s->title, 'color' => $s->color]);
    }

    $tkShowTrends = (in_array(\App\Models\HomeSection::$trend_categories, $tkEnabled) and !empty($trendCategories) and count($trendCategories));
    $tkShowTracks = (in_array(\App\Models\HomeSection::$latest_classes, $tkEnabled)
        and ((!empty($latestWebinars) and count($latestWebinars)) or (!empty($trackCategories) and count($trackCategories))));
    $tkShowPartners = (in_array(\App\Models\HomeSection::$instructors, $tkEnabled) and !empty($showcasePartners) and count($showcasePartners));
    $tkShowClients = (in_array(\App\Models\HomeSection::$testimonials, $tkEnabled) and !empty($showcaseClients) and count($showcaseClients));

    $tkEvents = collect($events)->merge($oldEvents);
    $tkShowEvents = (in_array(\App\Models\HomeSection::$store_products, $tkEnabled) and $tkEvents->isNotEmpty());
    $tkToday = \Carbon\Carbon::now()->format('Y-m-d');
@endphp

@push('styles_top')
    <link rel="preload" href="{{ $tkAsset }}/home-tk.js?v={{ $tkVer }}" as="script">
    <link rel="stylesheet" href="{{ $tkAsset }}/home-tk.css?v={{ $tkVer }}">
@endpush

@section('content')
<div class="tk" dir="{{ $tkRtl ? 'rtl' : 'ltr' }}">
    {{-- إخفاء عناصر الظهور قبل الرسم الأول، مع ضمان ظهورها إن لم يُحمَّل السكربت --}}
    <script>(function(r){r.classList.add('tk-js');setTimeout(function(){if(!window.__tkReady){r.querySelectorAll('[data-tk-reveal]').forEach(function(e){e.classList.add('is-in')})}},3000)})(document.currentScript.parentNode)</script>

    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <defs>
            <symbol id="tk-i-arrow" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></symbol>
            <symbol id="tk-i-target" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/><path d="M12 12l7-7M16 5h3v3"/></g></symbol>
            <symbol id="tk-i-doc" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="13" height="18" rx="2"/><path d="M8 8h5M8 12h5M8 16h3"/><path d="M15 17l5-5 1.5 1.5-5 5H15z"/></g></symbol>
            <symbol id="tk-i-group" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="11" rx="1.5"/><circle cx="8" cy="18" r="1.6"/><circle cx="12" cy="18" r="1.6"/><circle cx="16" cy="18" r="1.6"/><path d="M7 7h6M7 10h10"/></g></symbol>
            <symbol id="tk-i-chart" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16"/><path d="M6 16v-3M10 16v-6M14 16v-4M18 16V7"/><path d="M5 10l5-4 4 3 5-5"/></g></symbol>
            <symbol id="tk-i-search" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></g></symbol>
            <symbol id="tk-i-layers" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/></g></symbol>
            <symbol id="tk-i-chat" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M4 5h16v11H9l-5 4z"/></g></symbol>
            <symbol id="tk-i-quote" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h5"/></g></symbol>
            <symbol id="tk-i-check" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
            <symbol id="tk-i-clock" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></g></symbol>
            <symbol id="tk-i-calendar" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></g></symbol>
            <symbol id="tk-i-globe" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.6 2.7 2.6 14.3 0 17M12 3.5c-2.6 2.7-2.6 14.3 0 17"/></g></symbol>
            <symbol id="tk-i-timer" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3.5h10M7 20.5h10M8 3.5v3.2c0 1.5 4 3.3 4 5.3s-4 3.8-4 5.3v3.2M16 3.5v3.2c0 1.5-4 3.3-4 5.3s4 3.8 4 5.3v3.2"/></g></symbol>
            <symbol id="tk-i-pin" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6.5-5.6-6.5-10.5a6.5 6.5 0 0 1 13 0C18.5 15.4 12 21 12 21z"/><circle cx="12" cy="10.5" r="2.3"/></g></symbol>
            <symbol id="tk-i-spark" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2l1.9 6.1L20 10l-6.1 1.9L12 18l-1.9-6.1L4 10l6.1-1.9z"/></symbol>
        </defs>
    </svg>

    {{-- ================= 1) البطل: خلفية WebGL ================= --}}
    <section class="tk-hero" aria-label="{{ __('home.slider_label') }}">
        <canvas class="tk-gl" data-tk-gl="hero" aria-hidden="true"></canvas>
        <div class="tk-hero-veil" aria-hidden="true"></div>

        <div class="tk-container tk-hero-grid">
            <div class="tk-hero-copy">
                <span class="tk-badge" data-tk-reveal><span class="tk-badge-dot"></span>{{ $tkFirst['eyebrow'] ?? __('home.tk_hero_badge') }}</span>

                <h1 class="tk-hero-title" data-tk-reveal style="--d:.08s" data-tk-slide-title>{{ $tkFirst['title'] ?? __('home.tk_hero_badge') }}</h1>

                <p class="tk-hero-sub" data-tk-reveal style="--d:.16s" data-tk-slide-hint data-default="{{ __('home.tk_hero_sub') }}">{{ $tkFirst['hint'] ?? __('home.tk_hero_sub') }}</p>

                <div class="tk-hero-actions" data-tk-reveal style="--d:.24s">
                    <a href="{{ !empty($tkFirst['b1l']) ? $tkFirst['b1l'] : ($tkShowTracks ? '#tk-programs' : $tkPlanUrl) }}" class="tk-btn tk-btn--primary tk-magnetic" data-tk-slide-b1>
                        <span>{{ !empty($tkFirst['b1']) ? $tkFirst['b1'] : __('home.tk_explore') }}</span>
                        <svg aria-hidden="true"><use href="#tk-i-arrow"/></svg>
                    </a>
                    <a href="{{ !empty($tkFirst['b2l']) ? $tkFirst['b2l'] : $tkContactUrl }}" class="tk-btn tk-btn--glass tk-magnetic" data-tk-slide-b2>
                        <span>{{ !empty($tkFirst['b2']) ? $tkFirst['b2'] : __('home.Contact_us') }}</span>
                    </a>
                </div>

                @if ($tkSlides->count() > 1)
                    <div class="tk-slide-tabs" role="tablist" data-tk-reveal style="--d:.32s" aria-label="{{ __('home.slider_label') }}">
                        @foreach ($tkSlides as $i => $slide)
                            <button type="button" role="tab" class="tk-slide-tab {{ $i === 0 ? 'is-active' : '' }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" data-tk-slide="{{ $i }}">
                                <span class="tk-slide-tab-label">{{ $slide['eyebrow'] ?: $slide['title'] }}</span>
                                <span class="tk-slide-tab-bar"><i></i></span>
                            </button>
                        @endforeach
                    </div>
                    <script type="application/json" id="tkSlidesData">@json($tkSlides)</script>
                @endif
            </div>

            <div class="tk-hero-visual" data-tk-reveal style="--d:.2s">
                <div class="tk-orbit" aria-hidden="true"><span></span><span></span></div>
                <div class="tk-hero-card tk-tilt" data-tk-tilt="10">
                    <div class="tk-hero-card-media">
                        <img src="{{ $tkFirst['image'] }}" data-tk-slide-img data-fallback="{{ $tkBrandImage }}" alt="" fetchpriority="high">
                    </div>
                    <div class="tk-hero-card-shine" aria-hidden="true"></div>
                </div>

                @if ($tkStats->count())
                    @foreach ($tkStats->take(2) as $stat)
                        <div class="tk-float-card tk-float-card--{{ $loop->index }}" aria-hidden="true">
                            <span class="tk-float-ico"><svg><use href="#tk-i-{{ $loop->index ? 'group' : 'chart' }}"/></svg></span>
                            <span><b data-tk-count="{{ $stat['count'] }}">{{ $stat['count'] }}</b><small>{{ \App\Support\TamkeenBrand::text($stat['title']) }}</small></span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        @if ($tkStats->count())
            <div class="tk-container">
                <dl class="tk-stats" data-tk-reveal style="--d:.36s">
                    @foreach ($tkStats as $stat)
                        <div class="tk-stat">
                            <dt>{{ $stat['title'] }}</dt>
                            <dd><span data-tk-count="{{ $stat['count'] }}">{{ $stat['count'] }}</span><em>+</em></dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif

        <a href="#tk-after-hero" class="tk-scroll-cue" aria-label="{{ __('home.tk_scroll') }}"><span></span></a>
    </section>

    <div id="tk-after-hero"></div>

    {{-- ================= 2) شركاء وعملاء: شريط متحرك ================= --}}
    @if ($tkShowPartners || $tkShowClients)
        <section class="tk-trust" aria-labelledby="tkTrustTitle">
            <div class="tk-container">
                <h2 class="tk-trust-title" id="tkTrustTitle" data-tk-reveal>{{ __('home.tk_trusted') }}</h2>
            </div>

            @foreach ([['items' => $tkShowPartners ? $showcasePartners : collect(), 'label' => trans('app.comapny'), 'rev' => false], ['items' => $tkShowClients ? $showcaseClients : collect(), 'label' => trans('app.clients'), 'rev' => true]] as $row)
                @if (count($row['items']))
                    <div class="tk-marquee {{ $row['rev'] ? 'tk-marquee--rev' : '' }}" role="region" aria-label="{{ $row['label'] }}">
                        <div class="tk-marquee-track">
                            @for ($copy = 0; $copy < 2; $copy++)
                                <ul class="tk-marquee-list" @if($copy) aria-hidden="true" @endif>
                                    @foreach ($row['items'] as $item)
                                        <li>
                                            @if (!empty($item->link))
                                                <a href="{{ $item->link }}" target="_blank" rel="noopener" class="tk-logo" @if($copy) tabindex="-1" @endif>
                                            @else
                                                <span class="tk-logo">
                                            @endif
                                                <img src="{{ $item->image }}" alt="{{ $copy ? '' : ($item->display_title ?: $item->title) }}" loading="lazy">
                                            @if (!empty($item->link))
                                                </a>
                                            @else
                                                </span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endfor
                        </div>
                    </div>
                @endif
            @endforeach
        </section>
    @endif

    {{-- ================= 3) مجالات التدريب: شبكة Bento ================= --}}
    @if ($tkShowTrends)
        <section class="tk-section tk-fields" aria-labelledby="tkFieldsTitle">
            <div class="tk-container">
                <header class="tk-head" data-tk-reveal>
                    <span class="tk-kicker"><svg aria-hidden="true"><use href="#tk-i-spark"/></svg>{{ __('home.tk_fields_kicker') }}</span>
                    <h2 id="tkFieldsTitle">{{ trans('home.training_fields') }}</h2>
                    <p>{{ __('home.tk_fields_sub') }}</p>
                </header>

                <div class="tk-bento">
                    @foreach ($trendCategories as $trend)
                        @if (!empty($trend->category))
                            <a href="{{ $tkBase . $trend->category->getUrl() }}" class="tk-bento-card tk-spot tk-tilt {{ $loop->first ? 'tk-bento-card--hero' : '' }}" data-tk-tilt="5" data-tk-reveal style="--d:{{ $loop->index * .07 }}s">
                                <span class="tk-bento-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="tk-bento-icon"><img src="{{ $trend->getIcon() }}" alt="" loading="lazy"></span>
                                <span class="tk-bento-title">{{ $trend->category->title }}</span>
                                <span class="tk-bento-go" aria-hidden="true"><svg><use href="#tk-i-arrow"/></svg></span>
                            </a>
                        @endif
                    @endforeach
                </div>

                <div class="tk-center" data-tk-reveal>
                    <a href="{{ $tkBase }}/classes" class="tk-btn tk-btn--dark tk-magnetic"><span>{{ __('home.browse_all') }}</span><svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 4) كيف نعمل: خط زمني يمتلئ مع التمرير ================= --}}
    <section class="tk-section tk-plan" aria-labelledby="tkPlanTitle">
        <div class="tk-plan-glow" aria-hidden="true"></div>
        <div class="tk-container">
            <header class="tk-head tk-head--light" data-tk-reveal>
                <span class="tk-kicker tk-kicker--light"><svg aria-hidden="true"><use href="#tk-i-spark"/></svg>{{ __('home.tk_plan_kicker') }}</span>
                <h2 id="tkPlanTitle">{{ __('home.training_plan_title') }}</h2>
                <p>{{ __('home.Choose_path') }}</p>
            </header>

            <ol class="tk-timeline" data-tk-timeline>
                <span class="tk-timeline-line" aria-hidden="true"><i></i></span>
                @foreach ($tkSteps as $step)
                    <li class="tk-step" data-tk-reveal style="--d:{{ $loop->index * .12 }}s">
                        <span class="tk-step-ico"><svg aria-hidden="true"><use href="#{{ $step['icon'] }}"/></svg></span>
                        <span class="tk-step-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                    </li>
                @endforeach
            </ol>

            <div class="tk-plan-banner" data-tk-reveal>
                <div class="tk-plan-banner-media"><img src="{{ $tkImg }}/plan-man.jpg" alt="" loading="lazy"></div>
                <div class="tk-plan-banner-body">
                    <h3>{{ __('home.browse_training_plan') }}</h3>
                    <div class="tk-hero-actions">
                        <a href="{{ $tkPlanUrl }}" class="tk-btn tk-btn--primary tk-magnetic"><span>{{ __('home.browse_training_plan') }}</span><svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
                        <a href="{{ $tkPlanUrl }}" class="tk-btn tk-btn--glass tk-magnetic"><span>{{ __('home.book_seat') }}</span></a>
                    </div>
                </div>
                <div class="tk-plan-banner-media tk-plan-banner-media--screen"><img src="{{ $tkImg }}/plan-screen.jpg" alt="" loading="lazy"></div>
            </div>
        </div>
    </section>

    {{-- ================= 5) البرامج: مسار أفقي قابل للسحب ================= --}}
    @if ($tkShowTracks)
        <section class="tk-section tk-programs" id="tk-programs" aria-labelledby="tkProgramsTitle">
            <div class="tk-container">
                <header class="tk-head tk-head--row" data-tk-reveal>
                    <div>
                        <span class="tk-kicker"><svg aria-hidden="true"><use href="#tk-i-spark"/></svg>{{ __('home.tk_programs_kicker') }}</span>
                        <h2 id="tkProgramsTitle">{{ __('home.tk_programs_title') }}</h2>
                    </div>
                    <div class="tk-rail-nav">
                        <button type="button" class="tk-round" data-tk-rail-prev aria-label="{{ __('home.tk_prev') }}"><svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></button>
                        <button type="button" class="tk-round" data-tk-rail-next aria-label="{{ __('home.tk_next') }}"><svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></button>
                    </div>
                </header>

                @if (!empty($trackCategories) and count($trackCategories))
                    <form action="{{ url()->current() }}#tk-programs" method="GET" class="tk-pills" data-tk-reveal>
                        <button type="submit" name="track_category" value="" class="tk-pill {{ empty($selectedTrackCategory) ? 'is-active' : '' }}">{{ __('home.all') }}</button>
                        @foreach ($trackCategories as $trackCategory)
                            <button type="submit" name="track_category" value="{{ $trackCategory->id }}" class="tk-pill {{ (string) $trackCategory->id === (string) ($selectedTrackCategory ?? '') ? 'is-active' : '' }}">{{ $trackCategory->title }}</button>
                        @endforeach
                    </form>
                @endif
            </div>

            @if (!empty($latestWebinars) and count($latestWebinars))
                <div class="tk-rail" data-tk-rail tabindex="0" aria-label="{{ __('home.tk_drag_hint') }}">
                    @foreach ($latestWebinars as $webinar)
                        @php
                            $tkDetails = json_decode((string) $webinar->details, true);
                            $tkDetail = is_array($tkDetails) ? ($tkDetails[0] ?? []) : [];
                            $tkPrice = (isset($tkDetail['price']) and is_numeric($tkDetail['price'])) ? (float) $tkDetail['price'] : (float) ($webinar->price ?? 0);
                        @endphp
                        <article class="tk-course" data-tk-reveal style="--d:{{ min($loop->index, 4) * .07 }}s">
                            <a href="{{ $webinar->getUrl() }}" class="tk-course-media" tabindex="-1" aria-hidden="true" draggable="false">
                                <img src="{{ $webinar->getImage() }}" alt="" loading="lazy" draggable="false">
                                <span class="tk-course-price">{{ $tkPrice > 0 ? number_format($tkPrice, 0) . ' ' . trans('public.SAR') : trans('public.free') }}</span>
                            </a>
                            <div class="tk-course-body">
                                <h3><a href="{{ $webinar->getUrl() }}" draggable="false">{{ $webinar->title }}</a></h3>
                                <ul class="tk-chips">
                                    @if (!empty($tkDetail['date']))
                                        <li><svg aria-hidden="true"><use href="#tk-i-calendar"/></svg>{{ $tkDetail['date'] }}</li>
                                    @endif
                                    @if (!empty($tkDetail['location']))
                                        <li><svg aria-hidden="true"><use href="#tk-i-pin"/></svg>{{ $tkDetail['location'] }}</li>
                                    @endif
                                    @if (!empty($tkDetail['ndays']))
                                        <li><svg aria-hidden="true"><use href="#tk-i-timer"/></svg>{{ $tkDetail['ndays'] }} {{ trans('public.Days') }}</li>
                                    @elseif (!empty($webinar->duration))
                                        <li><svg aria-hidden="true"><use href="#tk-i-clock"/></svg>{{ convertMinutesToHourAndMinute($webinar->duration) }} {{ trans('home.hours') }}</li>
                                    @endif
                                    @if (!empty($tkDetail['lang']))
                                        <li><svg aria-hidden="true"><use href="#tk-i-globe"/></svg>{{ $tkDetail['lang'] === 'AR' ? trans('public.Arabic') : ($tkDetail['lang'] === 'EN' ? trans('public.English') : trans('public.Bilanguage')) }}</li>
                                    @endif
                                </ul>
                                <a href="{{ $webinar->getUrl() }}" class="tk-link" draggable="false">{{ trans('public.details') }}<svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="tk-container"><p class="tk-empty">{{ __('home.no_programs') }}</p></div>
            @endif

            <div class="tk-container tk-center" data-tk-reveal>
                <a href="{{ $tkPlanUrl }}" class="tk-btn tk-btn--dark tk-magnetic"><span>{{ __('home.Browse_programs') }}</span><svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
            </div>
        </section>
    @endif

    {{-- أقسام المنصة التي تُفعَّل من لوحة التحكم (الدورات القادمة، المدونة، ...) --}}
    <div class="tk-legacy">
        @include('web.default.pages.includes.home_platform_sections')
    </div>

    {{-- ================= 6) حلولنا ================= --}}
    <section class="tk-section tk-solutions" aria-labelledby="tkSolTitle">
        <div class="tk-container">
            <header class="tk-head" data-tk-reveal>
                <span class="tk-kicker"><svg aria-hidden="true"><use href="#tk-i-spark"/></svg>{{ __('home.tk_solutions_kicker') }}</span>
                <h2 id="tkSolTitle">{{ __('home.Solutions_organizations') }}</h2>
            </header>

            <div class="tk-sol-grid">
                <article class="tk-sol tk-sol--org" data-tk-reveal>
                    <div class="tk-sol-border" aria-hidden="true"></div>
                    <h3>{{ __('home.Programs_organization') }}</h3>
                    <p>{{ __('home.design_customized_training') }}</p>
                    <ul class="tk-sol-feats">
                        @foreach ($tkOrgFeatures as $feature)
                            <li class="tk-spot">
                                <span class="tk-sol-ico"><svg aria-hidden="true"><use href="#{{ $feature['icon'] }}"/></svg></span>
                                <span><b>{{ $feature['tag'] }}</b><small>{{ $feature['text'] }}</small></span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ $tkBase }}/request-consulting" class="tk-btn tk-btn--primary tk-magnetic"><span>{{ __('home.Request_consultation') }}</span><svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
                </article>

                <article class="tk-sol tk-sol--content" data-tk-reveal style="--d:.12s">
                    <div class="tk-sol-media"><img src="{{ $tkImg }}/content-dev.svg" alt="" loading="lazy"></div>
                    <h3>{{ __('home.Content_development') }}</h3>
                    <p>{{ __('home.Integrated_solutions') }}</p>
                    <ul class="tk-checks">
                        <li><svg aria-hidden="true"><use href="#tk-i-check"/></svg>{{ __('home.training_packages') }}</li>
                        <li><svg aria-hidden="true"><use href="#tk-i-check"/></svg>{{ __('home.elearning_content') }}</li>
                        <li><svg aria-hidden="true"><use href="#tk-i-check"/></svg>{{ __('home.review_accreditation') }}</li>
                    </ul>
                    <div class="tk-hero-actions">
                        <a href="{{ $tkBase }}/request-content-development" class="tk-btn tk-btn--dark tk-magnetic"><span>{{ __('home.Request_now') }}</span></a>
                        <a href="{{ $tkBase }}/content/content_development" class="tk-link">{{ __('home.view_service') }}<svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ================= 7) دعوة للتواصل: WebGL ثاني ================= --}}
    <section class="tk-section tk-cta-wrap" aria-labelledby="tkCtaTitle">
        <div class="tk-container">
            <div class="tk-cta" data-tk-reveal>
                <canvas class="tk-gl" data-tk-gl="cta" aria-hidden="true"></canvas>
                <div class="tk-cta-body">
                    <h2 id="tkCtaTitle">{{ __('home.have_specific_training') }}</h2>
                    <p>{{ __('home.team_is_ready') }}</p>
                </div>
                <div class="tk-hero-actions">
                    <a href="{{ $tkBase }}/request-quotation" class="tk-btn tk-btn--primary tk-magnetic"><svg aria-hidden="true"><use href="#tk-i-quote"/></svg><span>{{ __('home.Request_quotation') }}</span></a>
                    <a href="{{ $tkContactUrl }}" class="tk-btn tk-btn--glass tk-magnetic"><svg aria-hidden="true"><use href="#tk-i-chat"/></svg><span>{{ __('home.Contact_us') }}</span></a>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 8) الفعاليات ================= --}}
    @if ($tkShowEvents)
        <section class="tk-section tk-events" aria-labelledby="tkEventsTitle">
            <div class="tk-container">
                <header class="tk-head tk-head--row" data-tk-reveal>
                    <div>
                        <span class="tk-kicker"><svg aria-hidden="true"><use href="#tk-i-spark"/></svg>{{ __('home.tk_events_kicker') }}</span>
                        <h2 id="tkEventsTitle">{{ trans('events.events') }}</h2>
                    </div>
                    <a href="{{ route($tkLocale === 'en' ? 'web.events.en' : 'web.events.ar') }}" class="tk-link">{{ __('home.view_all_events') }}<svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
                </header>

                <div class="tk-events-grid">
                    @foreach ($tkEvents as $event)
                        @php
                            $tkEvDate = \Carbon\Carbon::parse($event->start_date);
                            $tkEvDay = $tkEvDate->format('Y-m-d');
                            $tkEvEnd = !empty($event->end_date) ? max($tkEvDay, \Carbon\Carbon::parse($event->end_date)->format('Y-m-d')) : $tkEvDay;
                            $tkEvStatus = $tkEvDay > $tkToday ? 'upcoming' : ($tkEvEnd >= $tkToday ? 'current' : 'ended');
                            $tkEvUrl = $tkBase . '/event/' . $event->slug;
                        @endphp
                        <article class="tk-event tk-tilt" data-tk-tilt="4" data-tk-reveal style="--d:{{ ($loop->index % 3) * .1 }}s">
                            <a href="{{ $tkEvUrl }}" class="tk-event-media" tabindex="-1" aria-hidden="true">
                                <img src="{{ $event->image }}" alt="" loading="lazy">
                                <span class="tk-event-date"><b>{{ $tkEvDate->format('d') }}</b><span>{{ $tkEvDate->translatedFormat('M Y') }}</span></span>
                                <span class="tk-event-status tk-event-status--{{ $tkEvStatus }}">{{ __('home.event_' . $tkEvStatus) }}</span>
                            </a>
                            <div class="tk-event-body">
                                <h3><a href="{{ $tkEvUrl }}">{{ $event->title }}</a></h3>
                                <p>{{ truncate(trim(html_entity_decode(strip_tags($event->details))), 110) }}</p>
                                <ul class="tk-chips">
                                    @if (!empty($event->time))
                                        <li><svg aria-hidden="true"><use href="#tk-i-clock"/></svg>{{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</li>
                                    @endif
                                    @if (!empty($event->location))
                                        <li><svg aria-hidden="true"><use href="#tk-i-pin"/></svg>{{ $event->location }}</li>
                                    @endif
                                </ul>
                                <a href="{{ $tkEvUrl }}" class="tk-link">{{ __('home.more_details') }}<svg aria-hidden="true"><use href="#tk-i-arrow"/></svg></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts_bottom')
    {{-- سكربتات أقسام المنصة القديمة (سلايدر الدورات) --}}
    <link rel="stylesheet" href="/assets/default/vendors/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="/assets/default/vendors/owl-carousel2/owl.carousel.min.css">
    <script src="/assets/default/vendors/swiper/swiper-bundle.min.js"></script>
    <script src="/assets/default/vendors/owl-carousel2/owl.carousel.min.js"></script>
    {{-- home.min.js ينشئ Parallax لعناصر غير موجودة في هذا التصميم --}}
    <script>window.Parallax = window.Parallax || function () {};</script>
    <script src="/assets/default/js/parts/home.min.js"></script>
    <script src="{{ $tkAsset }}/home-tk.js?v={{ $tkVer }}" defer></script>@endpush
