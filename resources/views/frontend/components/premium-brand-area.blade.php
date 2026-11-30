<section class="premium-brand-area" aria-label="{{ __('Trusted brands') }}">
    <div class="container">
        <div class="premium-brand-heading">
            <span class="premium-brand-kicker">{{ __('Trusted partners') }}</span>
            <h2>{{ __('Care with standards you can trust') }}</h2>
        </div>
        <div class="premium-brand-grid">
            @foreach ($brands as $brand)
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
            @endforeach
        </div>
    </div>
</section>

<style>
    .premium-brand-area {
        position: relative;
        z-index: 2;
        padding: 38px 0;
        background: #fff;
        border-top: 1px solid #edf0e9;
        border-bottom: 1px solid #edf0e9;
    }
    .premium-brand-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }
    .premium-brand-kicker {
        color: #7c8d64;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
    }
    .premium-brand-heading h2 {
        margin: 0;
        color: #17332a;
        font-size: 25px;
        letter-spacing: -.02em;
    }
    .premium-brand-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }
    .premium-brand-card {
        min-height: 132px;
        display: grid;
        grid-template-columns: 78px 1fr 24px;
        align-items: center;
        gap: 14px;
        padding: 18px;
        color: #17332a;
        background: #f7f8f4;
        border: 1px solid #edf0e9;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(23, 51, 42, .04);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .premium-brand-card:hover {
        transform: translateY(-4px);
        color: #17332a;
        border-color: #dce4d2;
        box-shadow: 0 18px 36px rgba(23, 51, 42, .10);
    }
    .premium-brand-logo {
        height: 78px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        background: #fff;
        border-radius: 14px;
        box-shadow: inset 0 0 0 1px #edf0e9;
    }
    .premium-brand-logo img {
        max-width: 100%;
        max-height: 52px;
        object-fit: contain;
    }
    .premium-brand-copy {
        min-width: 0;
    }
    .premium-brand-copy h3 {
        margin: 0 0 5px;
        color: #17332a;
        font-size: 16px;
        line-height: 1.25;
    }
    .premium-brand-copy p {
        display: -webkit-box;
        overflow: hidden;
        margin: 0;
        color: #6d776f;
        font-size: 12px;
        line-height: 1.45;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    .premium-brand-arrow {
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        color: #7c8d64;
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
    @media (max-width: 1199px) {
        .premium-brand-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 575px) {
        .premium-brand-area { padding: 28px 0; }
        .premium-brand-heading { align-items: flex-start; flex-direction: column; gap: 7px; }
        .premium-brand-heading h2 { font-size: 21px; }
        .premium-brand-grid { grid-template-columns: 1fr; }
        .premium-brand-card { min-height: 112px; }
    }
</style>
