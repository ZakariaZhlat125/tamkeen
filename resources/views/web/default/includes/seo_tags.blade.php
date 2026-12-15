{{--
    Shared SEO tags: robots, canonical, hreflang (ar/en) and, on the home page,
    Organization + WebSite structured data so Google shows the centre's name in
    both Arabic and English.
--}}
@php
    $seoPrivatePaths = [
        'admin', 'admin/*', 'panel', 'panel/*', 'login', 'register', 'logout',
        'forget-password', 'reset-password/*', 'verification', 'verification/*',
        'cart', 'cart/*', 'payments', 'payments/*', 'search', 'search/*',
        'ar/search', 'ar/search/*', 'en/search', 'en/search/*',
        '*/cart', '*/cart/*', '*/login', '*/register', 'my_api/*', 'api_sessions/*',
    ];
    $seoIsPrivate = request()->is(...$seoPrivatePaths);

    // Private areas (login, panel, cart...) are never indexed, whatever the page passes.
    $seoRobots = $seoIsPrivate ? 'noindex, nofollow' : ($pageRobot ?? 'index, follow');

    $seoRoot = 'https://' . preg_replace('/^www\./i', '', request()->getHost());
    $seoPath = trim(request()->path(), '/');
    $seoSegments = $seoPath === '' ? [] : explode('/', $seoPath);
    $seoLocales = ['ar', 'en'];
    $seoPrefix = (!empty($seoSegments) && in_array($seoSegments[0], $seoLocales)) ? $seoSegments[0] : null;
    $seoRest = $seoPrefix ? implode('/', array_slice($seoSegments, 1)) : $seoPath;
    $seoIsHome = $seoRest === '' && ($seoPrefix !== null || $seoPath === '');

    // Percent-encode each segment (Arabic slugs, spaces) the same way the sitemap does.
    // Real requests arrive already encoded, so decode first to avoid double encoding.
    $seoEncode = fn ($path) => implode('/', array_map(fn ($s) => rawurlencode(rawurldecode($s)), explode('/', $path)));

    // The bare "/" home serves the default (Arabic) locale, so point it at /ar.
    $seoCanonical = $seoRoot . '/' . (($seoPath === '') ? 'ar' : $seoEncode($seoPath));

    // hreflang: only for locale-prefixed URLs whose other-language twin is a real route.
    $seoAlternates = [];
    if (($seoPrefix !== null || $seoPath === '') && !$seoIsPrivate && stripos($seoRobots, 'noindex') === false) {
        foreach ($seoLocales as $seoLocale) {
            $seoAltPath = '/' . $seoLocale . ($seoRest !== '' ? '/' . $seoRest : '');
            try {
                $seoRoute = app('router')->getRoutes()->match(\Illuminate\Http\Request::create($seoAltPath, 'GET'));
                if ($seoRoute->isFallback) {
                    continue;
                }
            } catch (\Throwable $e) {
                continue;
            }
            $seoAlternates[$seoLocale] = $seoRoot . '/' . $seoEncode(ltrim($seoAltPath, '/'));
        }
        if (count($seoAlternates) < 2) {
            $seoAlternates = [];
        }
    }

    $seoNameAr = __('brand.full_name', [], 'ar');
    $seoNameEn = __('brand.full_name', [], 'en');
@endphp
<meta name="robots" content="{{ $seoRobots }}">
@if(!$seoIsPrivate)
<link rel="canonical" href="{{ $seoCanonical }}">
@foreach($seoAlternates as $seoLocale => $seoHref)
<link rel="alternate" hreflang="{{ $seoLocale }}" href="{{ $seoHref }}">
@endforeach
@if(!empty($seoAlternates['ar']))
<link rel="alternate" hreflang="x-default" href="{{ $seoAlternates['ar'] }}">
@endif
<meta property="og:url" content="{{ $seoCanonical }}">
@endif
@if($seoIsHome)
@php
    $seoLogo = !empty($generalSettings['logo']) ? $generalSettings['logo'] : ($generalSettings['fav_icon'] ?? '');
    $seoLogo = \Illuminate\Support\Str::startsWith($seoLogo, 'http') ? $seoLogo : $seoRoot . '/' . ltrim($seoLogo, '/');
    $seoOrganization = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        '@id' => $seoRoot . '/#organization',
        'name' => app()->getLocale() == 'ar' ? $seoNameAr : $seoNameEn,
        'alternateName' => [
            $seoNameAr,
            $seoNameEn,
            'تمكين',
            'مركز تمكين',
            'تمكين',
            'Tamkeen',
            'Tamkeen Training Center',
            'Tamkeen',
        ],
        'url' => $seoRoot . '/',
        'logo' => $seoLogo,
        'foundingDate' => '2011',
    ];
    $seoSocials = array_values(array_filter(config('brand.socials'), fn ($url) => is_string($url) && str_starts_with($url, 'https://')));
    if ($seoSocials) {
        $seoOrganization['sameAs'] = $seoSocials;
    }
    $seoWebsite = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => $seoRoot . '/#website',
        'name' => app()->getLocale() == 'ar' ? 'تمكين' : 'Tamkeen',
        'alternateName' => ['Tamkeen', 'تمكين', app()->getLocale() == 'ar' ? 'Tamkeen' : 'تمكين'],
        'url' => $seoRoot . '/',
        'inLanguage' => app()->getLocale(),
        'publisher' => ['@id' => $seoRoot . '/#organization'],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($seoOrganization, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
<script type="application/ld+json">{!! json_encode($seoWebsite, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endif
