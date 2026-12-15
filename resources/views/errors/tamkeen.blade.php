<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <title>{{ __('brand.error_' . $status) }} | {{ __('brand.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset(ltrim(config('brand.mark'), '/')) }}">
    <link rel="stylesheet" href="{{ asset('home-tk/identity.css') }}">
    <style>
        body { min-height: 100vh; min-height: 100dvh; margin: 0; display: grid; place-items: center; padding: 1.5rem; box-sizing: border-box; }
        main { max-width: 38rem; padding: clamp(1.5rem, 6vw, 4rem); background: #fff; border: 1px solid #dce7db; border-radius: 1.25rem; font-family: var(--tamkeen-font, sans-serif); }
        h1 { margin: 1.5rem 0 .5rem; font-size: clamp(1.6rem, 5vw, 2.4rem); line-height: 1.25; }
        p { margin: 0 0 1.5rem; color: #52635a; line-height: 1.7; }
        a { display: inline-block; padding: .65rem 1.05rem; border-radius: .6rem; background: #125748; color: #fff; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <main aria-labelledby="error-title">
        @include('web.default.includes.brand_wordmark')
        <h1 id="error-title">{{ __('brand.error_' . $status) }}</h1>
        <p>{{ __('brand.error_hint_' . $status) }}</p>
        <a href="{{ url(app()->getLocale() === 'ar' ? '/ar' : '/en') }}">{{ __('brand.back_home') }}</a>
    </main>
</body>
</html>
