@if ($brands->isNotEmpty())
<section class="premium-brand-area" aria-label="{{ __('Trusted partners') }}">
    <div class="container">
        <div class="premium-brand-heading">
            <div>
                <span class="premium-brand-kicker">{{ __('Trusted partners') }}</span>
                <h2>{{ __('Care with standards you can trust') }}</h2>
            </div>
            <div class="premium-brand-controls">
                <button class="premium-brand-prev" type="button" aria-label="{{ __('Previous partners') }}">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                </button>
                <button class="premium-brand-next" type="button" aria-label="{{ __('Next partners') }}">
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="swiper-container premium-brand-swiper" data-brand-count="{{ $brands->count() }}">
            <div class="swiper-wrapper">
                @foreach ($brands as $brand)
                    <div class="swiper-slide">
                        <a class="premium-brand-card" href="{{ $brand?->url ?: '#' }}" @if ($brand?->url) target="_blank" rel="noopener" @endif>
                            <div class="premium-brand-logo">
                                <img src="{{ asset($brand?->image) }}" alt="{{ $brand?->name }}">
                            </div>
                            <div class="premium-brand-copy">
                                <h3>{{ $brand?->name }}</h3>
                                @if ($brand?->description)
                                    <p>{{ $brand->description }}</p>
                                @endif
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
        padding: 48px 0;
        background: linear-gradient(120deg, #f8faf5 0%, #f0f4eb 100%);
    }
    .premium-brand-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }
    .premium-brand-kicker {
        display: block;
        margin-bottom: 7px;
        color: #71845d;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase;
    }
    .premium-brand-heading h2 {
        margin: 0;
        color: #17332a;
        font-size: 27px;
        font-weight: 600;
        letter-spacing: -.035em;
    }
    .premium-brand-controls {
        display: flex;
        flex: 0 0 auto;
        gap: 9px;
    }
    .premium-brand-controls button {
        width: 42px;
        height: 42px;
        color: #17332a;
        background: #fff;
        border: 1px solid #e4e9de;
        border-radius: 50%;
        transition: color .2s ease, background .2s ease, border-color .2s ease;
    }
    .premium-brand-controls button:hover {
        color: #fff;
        background: #17332a;
        border-color: #17332a;
    }
    .premium-brand-swiper {
        overflow: visible;
    }
    .premium-brand-card {
        min-height: 142px;
        display: grid;
        grid-template-columns: 82px minmax(0, 1fr) 28px;
        align-items: center;
        gap: 16px;
        padding: 20px;
        color: #17332a;
        background: rgba(255, 255, 255, .92);
        border: 1px solid rgba(222, 230, 215, .9);
        border-radius: 20px;
        box-shadow: 0 12px 32px rgba(23, 51, 42, .055);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .premium-brand-card:hover {
        transform: translateY(-3px);
        color: #17332a;
        border-color: #cedbc2;
        box-shadow: 0 18px 38px rgba(23, 51, 42, .11);
    }
    .premium-brand-logo {
        width: 82px;
        height: 82px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        background: #f7f9f4;
        border: 1px solid #edf1e9;
        border-radius: 17px;
    }
    .premium-brand-logo img {
        max-width: 100%;
        max-height: 58px;
        object-fit: contain;
    }
    .premium-brand-copy {
        min-width: 0;
    }
    .premium-brand-copy h3 {
        margin: 0 0 6px;
        color: #17332a;
        font-size: 17px;
        line-height: 1.25;
    }
    .premium-brand-copy p {
        display: -webkit-box;
        overflow: hidden;
        margin: 0;
        color: #707c72;
        font-size: 13px;
        line-height: 1.45;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    .premium-brand-arrow {
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        color: #71845d;
        border: 1px solid #dfe5d8;
        border-radius: 50%;
        font-size: 9px;
        transition: background .25s ease, color .25s ease;
    }
    .premium-brand-card:hover .premium-brand-arrow {
        color: #fff;
        background: #17332a;
        border-color: #17332a;
    }
    @media (max-width: 575px) {
        .premium-brand-area { padding: 34px 0; }
        .premium-brand-heading h2 { max-width: 280px; font-size: 22px; }
        .premium-brand-card { min-height: 124px; }
        .premium-brand-logo { width: 70px; height: 70px; }
        .premium-brand-card { grid-template-columns: 70px minmax(0, 1fr) 26px; gap: 12px; padding: 15px; }
    }
</style>
@endif
