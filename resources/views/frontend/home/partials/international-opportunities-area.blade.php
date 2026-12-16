@php
    $opportunityUrl = static function ($url) {
        return preg_match('/^https?:\/\//i', $url ?? '') ? $url : ($url ? url($url) : '#');
    };
@endphp

<section class="international-opportunities" aria-labelledby="international-opportunities-title">
    <div class="container">
        <div class="international-opportunities-hero">
            <div class="international-opportunities-copy">
                <span class="international-opportunities-kicker">
                    <i class="fas fa-plane" aria-hidden="true"></i>
                    {{ $internationalOpportunities['kicker'] }}
                </span>
                <h2 id="international-opportunities-title">{{ $internationalOpportunities['title'] }}</h2>
                <p>{{ $internationalOpportunities['description'] }}</p>
                <div class="international-opportunities-actions">
                    <a class="international-opportunities-primary"
                        href="{{ $opportunityUrl($internationalOpportunities['primary_button_url']) }}">
                        {{ $internationalOpportunities['primary_button_text'] }}
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="international-opportunities-secondary"
                        href="{{ $opportunityUrl($internationalOpportunities['secondary_button_url']) }}">
                        {{ $internationalOpportunities['secondary_button_text'] }}
                    </a>
                </div>
            </div>

            <div class="international-opportunities-visual">
                @if (!empty($internationalOpportunities['hero_image']))
                    <img src="{{ asset($internationalOpportunities['hero_image']) }}"
                        alt="{{ $internationalOpportunities['title'] }}" loading="lazy">
                @else
                    <div class="international-opportunities-globe" aria-hidden="true">
                        <span class="international-opportunities-orbit"></span>
                        <i class="fas fa-globe-americas"></i>
                        <i class="fas fa-user-nurse"></i>
                        <i class="fas fa-plane international-opportunities-plane"></i>
                    </div>
                @endif
            </div>
        </div>

        <div class="international-opportunities-destinations" id="career-destinations">
            @foreach ($internationalOpportunities['country_cards'] as $destination)
                @php
                    $destinationUrl = $opportunityUrl($destination['url'] ?? null);
                    $isExternalDestination = preg_match('/^https?:\/\//i', $destinationUrl);
                @endphp
                <a class="international-opportunity-card" href="{{ $destinationUrl }}"
                    @if ($isExternalDestination) target="_blank" rel="noopener noreferrer" @endif>
                    <span class="international-opportunity-flag" aria-hidden="true">{{ $destination['flag'] }}</span>
                    <span class="international-opportunity-details">
                        <strong>{{ $destination['name'] }}</strong>
                        <span>{{ $destination['description'] }}</span>
                    </span>
                    <i class="fas fa-arrow-right international-opportunity-arrow" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>
    </div>
</section>

<style>
    .international-opportunities {
        overflow: hidden;
        padding: 38px 0 30px;
        background: linear-gradient(120deg, #f8f8ff, #eeefff 60%, #f5f4ff);
    }

    .international-opportunities-hero {
        display: grid;
        min-height: 270px;
        grid-template-columns: minmax(0, 1fr) minmax(320px, .95fr);
        align-items: center;
        gap: 24px;
        padding: 12px 10px 24px;
    }

    .international-opportunities-copy {
        position: relative;
        z-index: 1;
        max-width: 570px;
    }

    .international-opportunities-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        padding: 6px 12px;
        color: #251a9c;
        background: #e3e1ff;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .international-opportunities-copy h2 {
        margin: 0 0 10px;
        color: #14145c;
        font-size: clamp(29px, 3.4vw, 42px);
        font-weight: 800;
        line-height: 1.08;
    }

    .international-opportunities-copy p {
        max-width: 500px;
        margin: 0;
        color: #171747;
        font-size: 15px;
        line-height: 1.5;
    }

    .international-opportunities-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
    }

    .international-opportunities-primary,
    .international-opportunities-secondary {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 9px 16px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .international-opportunities-primary {
        color: #fff;
        background: #4030dc;
        box-shadow: 0 7px 16px rgba(64, 48, 220, .2);
    }

    .international-opportunities-secondary {
        color: #2418a5;
        background: rgba(255, 255, 255, .7);
        border: 1px solid #6257ff;
    }

    .international-opportunities-primary:hover,
    .international-opportunities-secondary:hover {
        color: inherit;
        transform: translateY(-2px);
    }

    .international-opportunities-primary:hover {
        color: #fff;
        box-shadow: 0 10px 20px rgba(64, 48, 220, .28);
    }

    .international-opportunities-visual {
        position: relative;
        display: grid;
        min-height: 245px;
        place-items: center;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 68% 50%, rgba(108, 166, 239, .48), transparent 49%),
            linear-gradient(110deg, transparent, rgba(167, 174, 255, .28));
        border-radius: 180px 0 0 180px;
    }

    .international-opportunities-visual img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .international-opportunities-globe {
        position: relative;
        display: grid;
        width: 228px;
        height: 228px;
        place-items: center;
        color: #fff;
        background: radial-gradient(circle at 35% 30%, #a9d8ff, #4c83d6 70%);
        border: 9px solid rgba(255, 255, 255, .65);
        border-radius: 50%;
        box-shadow: 0 16px 42px rgba(44, 71, 160, .22);
    }

    .international-opportunities-globe > .fa-globe-americas {
        color: rgba(255, 255, 255, .7);
        font-size: 170px;
    }

    .international-opportunities-globe > .fa-user-nurse {
        position: absolute;
        right: 12px;
        bottom: -3px;
        display: grid;
        width: 96px;
        height: 120px;
        place-items: center;
        color: #fff;
        background: #1879c9;
        border: 7px solid #fff;
        border-radius: 50% 50% 12px 12px;
        font-size: 55px;
    }

    .international-opportunities-orbit {
        position: absolute;
        inset: 25px -27px;
        border: 2px solid rgba(255, 255, 255, .7);
        border-radius: 50%;
        transform: rotate(-24deg);
    }

    .international-opportunities-plane {
        position: absolute;
        top: 28px;
        right: -46px;
        color: #fff;
        font-size: 25px;
        transform: rotate(-24deg);
    }

    .international-opportunities-destinations {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin: -20px 0 0;
    }

    .international-opportunity-card {
        display: grid;
        min-height: 98px;
        grid-template-columns: 1fr 18px;
        grid-template-rows: auto 1fr;
        gap: 5px 8px;
        padding: 13px 15px;
        color: #14145c;
        background: rgba(255, 255, 255, .94);
        border: 1px solid rgba(65, 60, 170, .1);
        border-radius: 15px;
        box-shadow: 0 7px 18px rgba(37, 39, 101, .09);
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .international-opportunity-card:hover,
    .international-opportunity-card:focus-visible {
        color: #14145c;
        box-shadow: 0 12px 25px rgba(37, 39, 101, .15);
        transform: translateY(-3px);
    }

    .international-opportunity-card:focus-visible {
        outline: 2px solid #4030dc;
        outline-offset: 3px;
    }

    .international-opportunity-flag {
        grid-column: 1 / -1;
        font-size: 23px;
        line-height: 1;
    }

    .international-opportunity-details {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 2px;
    }

    .international-opportunity-details strong {
        font-size: 13px;
        line-height: 1.2;
    }

    .international-opportunity-details > span {
        font-size: 11px;
        line-height: 1.3;
    }

    .international-opportunity-arrow {
        align-self: end;
        color: #4939ef;
        font-size: 13px;
    }

    @media (max-width: 991px) {
        .international-opportunities-hero {
            grid-template-columns: minmax(0, 1fr) minmax(230px, .8fr);
        }

        .international-opportunities-destinations {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .international-opportunities {
            padding-top: 24px;
        }

        .international-opportunities-hero {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 8px 0 28px;
        }

        .international-opportunities-copy h2 {
            max-width: 540px;
        }

        .international-opportunities-visual {
            min-height: 210px;
            border-radius: 24px;
        }

        .international-opportunities-destinations {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-top: -14px;
        }
    }

    @media (max-width: 420px) {
        .international-opportunities-destinations {
            grid-template-columns: 1fr;
        }
    }
</style>
