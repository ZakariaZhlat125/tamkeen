@php
    $brandPageTitle = trim(\App\Support\TamkeenBrand::text($seoFullTitle ?? $pageTitle ?? ''));
    $brandName = __('brand.full_name');
    $brandTitle = $brandPageTitle === '' ? $brandName : $brandPageTitle;
    if (!\Illuminate\Support\Str::contains($brandTitle, ['تمكين', 'Tamkeen'], true)) {
        $brandTitle .= ' | ' . $brandName;
    }
@endphp
<title>{{ $brandTitle }}</title>
