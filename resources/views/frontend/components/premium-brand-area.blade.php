@if ($certificates->isNotEmpty())
<section class="premium-brand-area" aria-label="{{ __('Certificates') }}">
    <div class="container">
        <div class="premium-brand-heading">
            <div>
                <span class="premium-brand-kicker">{{ data_get($setting, 'certificate_section_kicker') ?: __('Our credentials') }}</span>
                <h2>{{ data_get($setting, 'certificate_section_title') ?: __('Certificates and accreditations') }}</h2>
            </div>
            @if ($certificates->count() > 4)
                <div class="premium-brand-controls">
                    <button class="premium-brand-prev" type="button" aria-label="{{ __('Previous certificates') }}">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    </button>
                    <button class="premium-brand-next" type="button" aria-label="{{ __('Next certificates') }}">
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            @endif
        </div>
        <div class="swiper-container premium-brand-swiper" data-brand-count="{{ $certificates->count() }}">
            <div class="swiper-wrapper">
                @foreach ($certificates as $certificate)
                    <div class="swiper-slide">
                        <a class="premium-brand-card" href="{{ $certificate?->url ?: asset($certificate?->image) }}" target="_blank" rel="noopener noreferrer">
                            <div class="premium-brand-logo premium-certificate-image">
                                <img src="{{ asset($certificate?->image) }}" alt="{{ $certificate?->name }}">
                            </div>
                            <div class="premium-brand-copy">
                                <h3>{{ $certificate?->name }}</h3>
                            </div>
                            <span class="premium-brand-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<style>
    .premium-brand-area {
        position: relative;
        z-index: 2;
        overflow: hidden;
        padding: 42px 0 46px;
        background: linear-gradient(
            115deg,
            var(--tg-common-color-dark-2) 0%,
            var(--tg-common-color-black) 58%,
            var(--tg-common-color-dark) 100%
        );
        background:
            radial-gradient(
                ellipse at 92% 10%,
                color-mix(in srgb, var(--tg-theme-secondary) 20%, transparent),
                transparent 34%
            ),
            linear-gradient(
                115deg,
                var(--tg-common-color-dark-2) 0%,
                var(--tg-common-color-black) 58%,
                var(--tg-common-color-dark) 100%
            );
    }
    .premium-brand-area::before {
        position: absolute;
        top: -110px;
        right: 14%;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }
    .premium-brand-area::after {
        position: absolute;
        top: -76px;
        right: calc(14% + 34px);
        width: 180px;
        height: 180px;
        border: 1px solid rgba(255, 255, 255, .06);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }
    .premium-brand-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }
    .premium-brand-heading > div:first-child {
        min-width: 0;
        flex: 1 1 220px;
    }
    .premium-brand-kicker {
        display: block;
        margin-bottom: 7px;
        color: var(--tg-theme-secondary);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .19em;
        text-transform: uppercase;
    }
    .premium-brand-heading h2 {
        margin: 0;
        color: #fff;
        font-size: 27px;
        font-weight: 600;
        letter-spacing: -.035em;
    }
    .premium-brand-controls {
        display: flex;
        flex: 0 0 auto;
        gap: 7px;
        margin-left: auto;
    }
    .premium-brand-controls button {
        width: 36px;
        height: 36px;
        display: grid;
        flex: 0 0 36px;
        place-items: center;
        padding: 0;
        color: #fff;
        background: var(--tg-theme-primary);
        border: 1px solid var(--tg-theme-primary);
        border-radius: 50%;
        transition: color .2s ease, background .2s ease, border-color .2s ease;
    }
    .premium-brand-controls button:hover {
        color: var(--tg-common-color-black);
        background: var(--tg-theme-secondary);
        border-color: var(--tg-theme-secondary);
    }
    .premium-brand-controls button:focus-visible {
        outline: 2px solid var(--tg-theme-secondary);
        outline-offset: 3px;
    }
    .premium-brand-swiper {
        overflow: visible;
    }
    .premium-brand-card {
        min-height: 112px;
        display: grid;
        grid-template-columns: minmax(0, 1fr) 28px;
        grid-template-rows: 160px auto;
        align-items: center;
        gap: 12px 15px;
        padding: 16px 18px;
        color: #fff;
        background: rgba(255, 255, 255, .055);
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 14px;
        box-shadow: 0 14px 34px rgba(5, 20, 16, .12);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .premium-brand-card:hover {
        transform: translateY(-2px);
        color: #fff;
        background: rgba(255, 255, 255, .09);
        border-color: color-mix(in srgb, var(--tg-theme-secondary) 70%, transparent);
        box-shadow: 0 18px 38px rgba(5, 20, 16, .2);
    }
    .premium-brand-logo {
        width: 68px;
        height: 68px;
        grid-column: 1 / -1;
        justify-self: center;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 9px;
        background: #f8f7f1;
        border: 1px solid rgba(255, 255, 255, .32);
        border-radius: 13px;
    }
    .premium-brand-logo.premium-certificate-image {
        width: 100%;
        height: 160px;
        padding: 8px;
        background: rgba(255, 255, 255, .96);
    }
    .premium-brand-logo img {
        max-width: 100%;
        max-height: 100%;
        width: 100%;
        object-fit: contain;
    }
    .premium-brand-copy {
        min-width: 0;
    }
    .premium-brand-copy h3 {
        margin: 0;
        color: #fff;
        font-size: 17px;
        line-height: 1.25;
    }
    .premium-brand-arrow {
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        color: var(--tg-theme-secondary);
        border: 1px solid color-mix(in srgb, var(--tg-theme-secondary) 50%, transparent);
        border-radius: 50%;
        font-size: 9px;
        grid-column: 2;
        grid-row: 2;
        transition: background .25s ease, color .25s ease;
    }
    .premium-brand-card:hover .premium-brand-arrow {
        color: var(--tg-common-color-black);
        background: var(--tg-theme-secondary);
        border-color: var(--tg-theme-secondary);
    }
    @media (max-width: 575px) {
        .premium-brand-area { padding: 32px 0 36px; }
        .premium-brand-heading > div:first-child { flex-basis: 100%; }
        .premium-brand-heading h2 { max-width: 280px; font-size: 22px; }
        .premium-brand-card { min-height: 100px; grid-template-rows: 145px auto; }
        .premium-brand-logo.premium-certificate-image { height: 145px; }
        .premium-brand-card { gap: 10px 12px; padding: 14px; }
    }
</style>
@endif
