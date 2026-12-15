<meta charset="utf-8">
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

@include('web.default.includes.seo_tags')

@if (isset($pageDescription) and !empty($pageDescription))
    <meta name="description" content="{{ \App\Support\TamkeenBrand::text($pageDescription) }}">
    <meta property="og:description" content="{{ \App\Support\TamkeenBrand::text($ogDescription ?? $pageDescription) }}">
    <meta name='twitter:description' content='{{ \App\Support\TamkeenBrand::text($ogDescription ?? $pageDescription) }}'>
@endif
<meta name="keywords" content="تمكين, تمكين للتدريب والاستشارات, مركز تمكين, Tamkeen, Tamkeen Training Center, Tamkeen">
<link rel="icon" type="image/png" href="{{ asset(ltrim(config('brand.mark'), '/')) }}">
<meta name="theme-color" content="#125748">
<!-- Windows Phone -->
<meta name="msapplication-starturl" content="/">
<meta name="msapplication-TileColor" content="#125748">
<meta name="msapplication-TileImage" content="{{ asset(ltrim(config('brand.mark'), '/')) }}">
<!-- iOS Safari -->
<meta name="apple-mobile-web-app-title" content="{{ !empty($generalSettings['site_name']) ? $generalSettings['site_name'] : '' }}">
<link rel="apple-touch-icon" href="{{ asset(ltrim(config('brand.mark'), '/')) }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<!-- Android -->
<meta name="application-name" content="{{ !empty($generalSettings['site_name']) ? $generalSettings['site_name'] : '' }}">
<meta name="mobile-web-app-capable" content="yes">
<!-- Other -->
<meta name="layoutmode" content="fitscreen/standard">
<link rel="home" href="{{ url('') }}">

<!-- Open Graph -->
<meta property='og:title' content='{{ \App\Support\TamkeenBrand::text($pageTitle ?? __('brand.full_name')) }}'>
<meta name='twitter:card' content='summary'>
<meta name='twitter:title' content='{{ \App\Support\TamkeenBrand::text($pageTitle ?? __('brand.full_name')) }}'>

@php
    if (empty($pageMetaImage)) {
        $pageMetaImage = !empty($generalSettings['fav_icon']) ? $generalSettings['fav_icon'] : '/';
    }
@endphp

<meta property='og:site_name' content='{{ app()->getLocale() == 'ar' ? 'تمكين' : 'Tamkeen' }}'>
<meta property='og:image' content='{{ url($pageMetaImage) }}'>
<meta name='twitter:image' content='{{ url($pageMetaImage) }}'>
<meta property='og:locale' content='{{ app()->getLocale() == 'ar' ? 'ar_AR' : 'en_US' }}'>
<meta property='og:type' content='website'>

{!! getSeoMetas('extra_meta_tags') !!}

