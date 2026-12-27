@php
    $opportunityUrl = static function ($url) {
        if (!$url) {
            return '#';
        }

        if (str_starts_with($url, '#') || str_starts_with($url, '/')) {
            return $url;
        }

        return preg_match('/^https?:\/\//i', $url) ? $url : url($url);
    };
@endphp

<section class="international-opportunities" aria-labelledby="international-opportunities-title">
    <div class="container">
        <div class="international-opportunities-hero">
            <div class="international-opportunities-copy">
                @if (!empty($internationalOpportunities['kicker']))
                    <span class="international-opportunities-kicker">{{ $internationalOpportunities['kicker'] }}</span>
                @endif
                <h2 id="international-opportunities-title">{{ $internationalOpportunities['title'] }}</h2>
                @if (!empty($internationalOpportunities['description']))
                    <p>{{ $internationalOpportunities['description'] }}</p>
                @endif
                <div class="international-opportunities-actions">
                    @if (!empty($internationalOpportunities['primary_button_text']))
                        <a class="international-opportunities-primary"
                            href="{{ $opportunityUrl($internationalOpportunities['primary_button_url']) }}">
                            {{ $internationalOpportunities['primary_button_text'] }}
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if (!empty($internationalOpportunities['secondary_button_text']))
                        <a class="international-opportunities-secondary"
                            href="{{ $opportunityUrl($internationalOpportunities['secondary_button_url']) }}">
                            {{ $internationalOpportunities['secondary_button_text'] }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="international-opportunities-visual">
                @if (!empty($internationalOpportunities['hero_image']))
                    <img src="{{ asset($internationalOpportunities['hero_image']) }}"
                        alt="{{ $internationalOpportunities['title'] }}" loading="lazy">
                @endif
            </div>
        </div>

        <div class="international-opportunities-destinations" id="career-destinations">
            @foreach ($internationalOpportunities['country_cards'] as $destination)
                @php
                    $url = $opportunityUrl($destination['url'] ?? '#');
                    $isExternal = preg_match('/^https?:\/\//i', $url);
                @endphp
                <a class="international-opportunity-card"
                    href="{{ $url }}"
                    @if ($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                    <div class="international-opportunity-card-main">
                        <span class="international-opportunity-flag" aria-hidden="true">{{ $destination['flag'] ?? '' }}</span>
                        <div class="international-opportunity-country">
                            <span class="international-opportunity-code">{{ $destination['code'] ?? '' }}</span>
                            <strong>{{ $destination['name'] ?? '' }}</strong>
                        </div>
                        <span class="international-opportunity-course-count">
                            {{ $destination['courses_count'] ?? 1 }} {{ ($destination['courses_count'] ?? 1) == 1 ? 'course' : 'courses' }}
                        </span>
                    </div>
                    <div class="international-opportunity-card-details">
                        @if (!empty($destination['course_name']))
                            <span>{{ $destination['course_name'] }}</span>
                        @endif
                        @if (!empty($destination['salary']))
                            <span class="international-opportunity-positive">↗ {{ $destination['salary'] }}</span>
                        @endif
                        @if (!empty($destination['local_income']))
                            <span class="international-opportunity-local">↗ {{ $destination['local_income'] }}</span>
                        @endif
                        @if (!empty($destination['pathway']))
                            <span>{{ $destination['pathway'] }}</span>
                        @elseif (!empty($destination['description']))
                            <span>{{ $destination['description'] }}</span>
                        @endif
                        @foreach ($destination['custom_fields'] ?? [] as $customField)
                            @if (!empty($customField['label']) || !empty($customField['value']))
                                <span>
                                    @if (!empty($customField['label'])){{ $customField['label'] }}: @endif
                                    {{ $customField['value'] ?? '' }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<style>
    .international-opportunities {
        padding: 10px 0 18px;
        background: #fff;
    }

    .international-opportunities-hero {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(320px, .95fr);
        align-items: center;
        gap: 24px;
        min-height: 270px;
        padding: 12px 10px 24px;
    }

    .international-opportunities-copy {
        max-width: 570px;
    }

    .international-opportunities-kicker {
        display: inline-flex;
        align-items: center;
        margin-bottom: 12px;
        color: var(--tg-theme-primary);
        font-size: var(--tg-body-font-size);
        font-weight: 700;
    }

    .international-opportunities-copy h2 {
        margin: 0 0 10px;
        color: var(--tg-heading-color);
        font-size: clamp(29px, 3.4vw, 42px);
        line-height: 1.08;
    }

    .international-opportunities-copy p {
        max-width: 500px;
        margin: 0;
        color: var(--tg-body-color);
        font-size: var(--tg-body-font-size);
        line-height: 1.5;
    }

    .international-opportunities-actions {
        display: flex;
        flex-wrap: wrap;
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
        font-size: var(--tg-body-font-size);
        font-weight: 700;
        text-decoration: none;
    }

    .international-opportunities-primary {
        color: #fff;
        background: var(--tg-theme-primary);
    }

    .international-opportunities-secondary {
        color: var(--tg-theme-primary);
        background: #fff;
        border: 1px solid var(--tg-theme-primary);
    }

    .international-opportunities-primary:hover,
    .international-opportunities-secondary:hover {
        color: var(--tg-theme-primary);
    }

    .international-opportunities-primary:hover {
        color: #fff;
    }

    .international-opportunities-visual {
        display: grid;
        min-height: 245px;
        place-items: center;
        overflow: hidden;
    }

    .international-opportunities-visual img {
        width: 100%;
        max-height: 300px;
        object-fit: contain;
    }

    .international-opportunities-destinations {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px 16px;
    }

    .international-opportunity-card {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        min-height: 150px;
        padding: 18px 18px 16px;
        color: #172033;
        font-size: var(--tg-body-font-size);
        background: #fff;
        border: 1px solid #ececef;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(17, 24, 39, .08);
        text-decoration: none;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .international-opportunity-card:hover,
    .international-opportunity-card:focus-visible {
        color: #172033;
        box-shadow: 0 7px 17px rgba(17, 24, 39, .16);
        transform: translateY(-2px);
    }

    .international-opportunity-card:focus-visible {
        outline: 2px solid #5d58df;
        outline-offset: 2px;
    }

    .international-opportunity-card-main {
        display: grid;
        grid-column: 1 / -1;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: start;
        gap: 8px;
    }

    .international-opportunity-flag {
        display: none;
    }

    .international-opportunity-country {
        display: grid;
        grid-column: 1;
        grid-row: 1;
        align-content: start;
        min-width: 0;
    }

    .international-opportunity-code {
        margin-bottom: 8px;
        color: #152033;
        font-size: 1em;
        font-weight: 500;
        line-height: 1;
    }

    .international-opportunity-country strong {
        overflow: hidden;
        color: #152033;
        font-size: 1em;
        line-height: 1.25;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .international-opportunity-course-count {
        grid-column: 2;
        grid-row: 1;
        align-self: start;
        justify-self: end;
        margin-top: -2px;
        padding: 3px 8px;
        color: var(--tg-theme-primary);
        background: color-mix(in srgb, var(--tg-theme-primary) 10%, transparent);
        border-radius: 999px;
        font-size: .75em;
        font-weight: 700;
        white-space: nowrap;
    }

    .international-opportunity-card-details {
        display: flex;
        grid-column: 1 / -1;
        flex-direction: column;
        gap: 3px;
        margin-top: 12px;
        padding-left: 0;
        color: #667085;
        font-size: .875em;
        line-height: 1.38;
    }

    .international-opportunity-card-details .international-opportunity-positive {
        color: var(--tg-theme-primary);
    }

    .international-opportunity-card-details .international-opportunity-local {
        color: var(--tg-theme-primary);
    }

    .international-opportunity-card-details > span:last-child:not(.international-opportunity-positive):not(.international-opportunity-local) {
        align-self: flex-start;
        margin-top: 4px;
        padding: 3px 8px;
        background: #f7f7fa;
        border: 1px solid #ececef;
        border-radius: 999px;
        white-space: normal;
    }

    @media (max-width: 991px) {
        .international-opportunities-destinations {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .international-opportunities-hero {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .international-opportunities-destinations {
            grid-template-columns: 1fr;
        }

        .international-opportunity-card {
            max-width: 430px;
            width: 100%;
            margin: 0 auto;
        }
    }
</style>
