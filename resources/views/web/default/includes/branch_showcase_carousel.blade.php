@once
<style>
    .bsc-carousel { padding: 8px 4px 0; margin-bottom: clamp(48px, 6vw, 80px); }
    .bsc-carousel .owl-stage { display: flex; }
    .bsc-carousel .owl-item { display: flex; padding: 14px 10px 18px; }
    .bsc-card {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 168px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 18px 16px;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(17, 24, 39, .05);
        text-decoration: none !important;
        overflow: hidden;
        transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
    }
    .bsc-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 3px;
        background: var(--primary, #1363a1);
        transform: scaleX(0);
        transition: transform .35s ease;
    }
    .bsc-card:hover {
        transform: translateY(-6px);
        border-color: transparent;
        box-shadow: 0 14px 30px rgba(17, 24, 39, .12);
    }
    .bsc-card:hover::before { transform: scaleX(1); }
    .bsc-logo {
        width: 100%;
        height: 84px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    /* Every logo fills the same box (scaled up or down, never cropped) so small
       images such as the ISO certificate look as big as the others. */
    .bsc-carousel .owl-item .bsc-logo img {
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        filter: grayscale(.25);
        opacity: .9;
        transition: filter .35s ease, opacity .35s ease, transform .35s ease;
    }
    .bsc-card:hover .bsc-logo img { filter: none; opacity: 1; transform: scale(1.05); }

    .bsc-carousel .owl-dots {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        margin-top: 14px;
    }
    .bsc-carousel .owl-dots.disabled { display: none; }
    .bsc-carousel .owl-dot span {
        display: block;
        width: 8px;
        height: 8px;
        margin: 0 !important;
        border-radius: 999px;
        background: #d5dbe5 !important;
        transition: width .3s ease, background-color .3s ease;
    }
    .bsc-carousel .owl-dot.active span {
        width: 24px;
        background: var(--primary, #1363a1) !important;
    }
    @media (max-width: 575px) {
        .bsc-card { min-height: 140px; padding: 14px 10px; }
        .bsc-logo { height: 64px; }
    }
</style>
<script>
    window.addEventListener('load', function () {
        if (!window.jQuery || !jQuery.fn.owlCarousel) return;

        jQuery('.bsc-carousel').each(function () {
            var $el = jQuery(this);
            if ($el.hasClass('owl-loaded')) return;

            var count = $el.children().length;
            var per = function (n) { return Math.min(n, count); };

            $el.owlCarousel({
                loop: count > 5,
                rewind: count <= 5,
                margin: 0,
                autoplay: count > 2,
                autoplayTimeout: 4000,
                autoplayHoverPause: true,
                smartSpeed: 700,
                slideBy: 'page',
                nav: false,
                dots: true,
                responsive: {
                    0: { items: per(2) },
                    576: { items: per(3) },
                    992: { items: per(4) },
                    1200: { items: per(5) }
                }
            });
        });
    });
</script>
@endonce

@if(!empty($items) and !$items->isEmpty())
    <div class="owl-carousel bsc-carousel">
        @foreach($items as $showcaseItem)
            @if(!empty($showcaseItem->link))
                <a href="{{ $showcaseItem->link }}" target="_blank" rel="noopener" class="bsc-card {{ $cardClass ?? '' }}">
            @else
                <div class="bsc-card {{ $cardClass ?? '' }}">
            @endif
                    <div class="bsc-logo">
                        <img src="{{ $showcaseItem->image }}" alt="{{ $showcaseItem->display_title ?: $showcaseItem->title }}" loading="lazy">
                    </div>
            @if(!empty($showcaseItem->link))
                </a>
            @else
                </div>
            @endif
        @endforeach
    </div>
@endif
