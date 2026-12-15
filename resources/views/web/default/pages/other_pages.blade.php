@extends(
    str_contains(request()->url(), 'egy')
        ? getTemplate().'.layouts.egy_app'
        : (str_contains(request()->url(), 'uae')
            ? getTemplate().'.layouts.uae_app'
            : getTemplate().'.layouts.app')
)

@php($isPolicyPage = $isPolicyPage ?? false)

@push('styles_top')
<style>
    .cart-banner {
        min-height: 200px;
        padding: 40px 0;
        background-color: #0a3cff;
    }

    .cart-banner h1 {
        font-size: 24px;
        line-height: 1.5;
    }

    /* ===== Page content ===== */
    .post-show {
        max-width: 900px;
        margin: 0 auto 60px;
        padding: clamp(20px, 4vw, 40px);
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .07);
        font-size: 16px;
        line-height: 1.9;
        color: #374151;
        overflow-wrap: anywhere;
    }

    /*
     * Content pasted from Word or other sites carries inline fonts, sizes,
     * line heights and backgrounds that make text overlap and look uneven.
     * Neutralize them so every page uses the same clean typography.
     */
    .post-show [style*="font-family"],
    .post-show font[face] {
        font-family: inherit !important;
    }

    .post-show [style*="font-size"],
    .post-show font[size] {
        font-size: inherit !important;
    }

    .post-show [style*="line-height"] {
        line-height: inherit !important;
    }

    .post-show span[style*="background"],
    .post-show font[style*="background"] {
        background: transparent !important;
    }

    .post-show [style*="letter-spacing"] {
        letter-spacing: normal !important;
    }

    .post-show img,
    .post-show iframe,
    .post-show video,
    .post-show table {
        max-width: 100% !important;
        height: auto;
    }

    .post-show table {
        display: block;
        overflow-x: auto;
    }

    /* Headings */
    .post-show h1 {
        font-size: clamp(26px, 4vw, 34px);
        font-weight: 700;
        line-height: 1.4 !important;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 25px;
        padding-bottom: 10px;
    }

    .post-show h1::after {
        content: '';
        width: 50px;
        height: 4px;
        background: #3498db;
        display: block;
        margin: 10px auto 0;
        border-radius: 2px;
    }

    .post-show h2 {
        font-size: clamp(21px, 3vw, 26px);
        font-weight: 700;
        line-height: 1.5 !important;
        color: #34495e;
        padding-inline-start: 12px;
        border-inline-start: 5px solid #3498db;
        margin: 28px 0 14px;
    }

    .post-show h3 {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.6 !important;
        color: #34495e;
        margin: 22px 0 10px;
    }

    .post-show h4,
    .post-show h5,
    .post-show h6 {
        font-size: 16px !important;
        font-weight: 400;
        line-height: 1.9 !important;
        color: #374151 !important;
        margin: 0 0 6px !important;
    }

    /* Blue section titles used inside pasted content (<font color="#0000ff">) */
    .post-show font[color="#0000ff"] {
        display: inline-block;
        margin-top: 18px;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.6;
        color: var(--primary, #1f3b64);
    }

    .post-show p {
        font-size: 16px;
        line-height: 1.9;
        color: #4b5563;
        text-align: start;
        margin: 0 0 14px !important;
    }

    .post-show p:empty,
    .post-show li p {
        margin-bottom: 0 !important;
    }

    .post-show a {
        color: var(--primary, #0d6efd) !important;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    /* Lists */
    .post-show ul,
    .post-show ol {
        padding: 0 !important;
        margin: 15px 0 !important;
        list-style: none !important;
    }

    .post-show ol {
        counter-reset: post-show-ol;
    }

    .post-show li {
        font-size: 16px;
        line-height: 1.8;
        padding: 10px 14px !important;
        background: #f3f6f9;
        margin: 0 0 8px !important;
        border-inline-start: 4px solid #2ecc71;
        border-radius: 6px;
        list-style: none !important;
    }

    .post-show ul > li::before {
        content: "✔";
        color: #2ecc71;
        font-weight: bold;
        margin-inline-end: 8px;
    }

    .post-show ol > li {
        counter-increment: post-show-ol;
        border-inline-start-color: #3498db;
    }

    .post-show ol > li::before {
        content: counter(post-show-ol) ".";
        color: #3498db;
        font-weight: 700;
        margin-inline-end: 8px;
    }

    .post-show blockquote {
        font-size: 18px;
        font-style: italic;
        color: #6b7280;
        border-inline-start: 5px solid #e74c3c;
        margin: 20px 0;
        background: #fdf2f2;
        padding: 15px;
        border-radius: 5px;
    }

    @if($isPolicyPage)
    .policy-document {
        max-width: 760px;
        text-align: start;
    }

    .policy-document h2 {
        margin-block: 34px 14px;
    }

    .policy-document h3 {
        margin-block: 24px 10px;
    }

    .policy-document > :first-child,
    .policy-document .address_lines > :first-child {
        margin-block-start: 0;
    }

    .policy-document p,
    .policy-document li {
        font-size: inherit;
        line-height: inherit;
    }

    .policy-document ul,
    .policy-document ol {
        padding-inline-start: 1.5em !important;
    }

    .policy-document li {
        padding: 0 !important;
        border: 0;
        background: transparent;
        list-style: inherit !important;
    }

    .policy-document ul {
        list-style: disc !important;
    }

    .policy-document ol {
        list-style: decimal !important;
    }

    .policy-document li::marker {
        color: #1f3b64;
    }

    .policy-document ul > li::before,
    .policy-document ol > li::before {
        content: none;
    }
    @endif

    @media (max-width: 575px) {
        .post-show { font-size: 15px; border-radius: 10px; }
        .post-show font[color="#0000ff"] { font-size: 17px; }
    }
</style>
@endpush

@section('content')
   <section class="cart-banner position-relative text-center">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-12 col-md-9 col-lg-7">
                <h1 class="font-30 text-white font-weight-bold">{{ $page->title }}</h1>
            </div>
        </div>
    </div>
</section>


    <section class="container mt-30">
    <div class="row">
        <div class="col-12">
            <div class="post-show{{ $isPolicyPage ? ' policy-document' : '' }}" @if($isPolicyPage) dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" @endif>
                {!! $pageContent ?? $page->content !!}
            </div>
        </div>
    </div>
</section>


@endsection

@push('scripts_bottom')
<script>
    // Hide empty blocks left by pasted content (e.g. <p><br></p>) so they don't leave large gaps.
    (function () {
        var root = document.querySelector('.post-show');
        if (!root) return;
        root.querySelectorAll('p, li, h1, h2, h3, h4, h5, h6, div').forEach(function (el) {
            var text = (el.textContent || '').replace(/[\s ​]+/g, '');
            if (text === '' && !el.querySelector('img, iframe, video, table, a, hr, input, svg')) {
                el.style.display = 'none';
            }
        });
    })();
</script>
@endpush
