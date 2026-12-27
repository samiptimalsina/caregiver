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

    // "1,500-2,200" => "1,500–2,200"
    $opportunityRange = static fn($text) => preg_replace('/(?<=[\dMK])\s?-\s?(?=\d)/', '–', (string) $text);

    // Accent gradient (start, middle, end) of the curve at the bottom of each card
    $opportunityAccents = [
        'jp' => ['#91b2fa', '#5173f3', '#1f37d3'],
        'il' => ['#9ed8d5', '#54bba5', '#016c4c'],
        'au' => ['#c0aefd', '#8355f8', '#5340e4'],
        'ca' => ['#fc778b', '#fa5779', '#eb3a56'],
        'us' => ['#49bdef', '#0a9fdf', '#0378c1'],
        'gb' => ['#8354f7', '#7c4ef7', '#4637e4'],
    ];
    $opportunityAccentCycle = array_values($opportunityAccents);
    $opportunityImagePath = 'frontend/img/international/';

    // The last two words of the heading are highlighted, the last one is underlined
    $titleWords = preg_split('/\s+/', trim($internationalOpportunities['title']));
    $titleLast = array_pop($titleWords);
    $titleAccent = count($titleWords) > 1 ? array_pop($titleWords) : '';
    $titleStart = implode(' ', $titleWords);
@endphp

<section class="international-opportunities" aria-labelledby="international-opportunities-title">
    <div class="international-opportunities-hero">
        <div class="container">
            <div class="international-opportunities-copy">
                @if (!empty($internationalOpportunities['kicker']))
                    <span class="international-opportunities-kicker">
                        <i class="fas fa-briefcase" aria-hidden="true"></i>
                        {{ $internationalOpportunities['kicker'] }}
                    </span>
                @endif
                <h2 id="international-opportunities-title">
                    {{ $titleStart }}
                    <span class="international-opportunities-accent">{{ $titleAccent }}
                        <span class="international-opportunities-underline">{{ $titleLast }}<svg viewBox="0 0 210 10"
                                preserveAspectRatio="none" aria-hidden="true" focusable="false">
                                <defs>
                                    <linearGradient id="io-underline" x1="0" x2="1">
                                        <stop offset="0" stop-color="#c9b8ff" />
                                        <stop offset=".5" stop-color="#5b4bf0" />
                                        <stop offset="1" stop-color="#0a2be0" />
                                    </linearGradient>
                                </defs>
                                <path d="M0 5C60 1 150 0 210 1C160 4 120 9 95 9C80 6 40 4 0 5Z" fill="url(#io-underline)" />
                            </svg></span></span>
                </h2>
                @if (!empty($internationalOpportunities['description']))
                    <p>{{ $internationalOpportunities['description'] }}</p>
                @endif
                <div class="international-opportunities-actions">
                    @if (!empty($internationalOpportunities['primary_button_text']))
                        <a class="international-opportunities-primary"
                            href="{{ $opportunityUrl($internationalOpportunities['primary_button_url']) }}">
                            <i class="fas fa-paper-plane" aria-hidden="true"></i>
                            {{ $internationalOpportunities['primary_button_text'] }}
                            <svg class="international-opportunities-arrow" viewBox="0 0 18 16" aria-hidden="true" focusable="false">
                                <path d="M1 8h15.5M10 1.5 16.5 8 10 14.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    @endif
                    @if (!empty($internationalOpportunities['secondary_button_text']))
                        <a class="international-opportunities-secondary"
                            href="{{ $opportunityUrl($internationalOpportunities['secondary_button_url']) }}">
                            <i class="fas fa-book-open" aria-hidden="true"></i>
                            {{ $internationalOpportunities['secondary_button_text'] }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="international-opportunities-visual">
            <img src="{{ asset($internationalOpportunities['hero_image'] ?: $opportunityImagePath . 'hero.webp') }}"
                alt="" loading="lazy">
        </div>
    </div>

    <div class="container">
        <div class="international-opportunities-destinations" id="career-destinations">
            @foreach ($internationalOpportunities['country_cards'] as $destination)
                @php
                    $url = $opportunityUrl($destination['url'] ?? '#');
                    $isExternal = preg_match('/^https?:\/\//i', $url);
                    $code = preg_replace('/[^a-z]/', '', strtolower($destination['code'] ?? ''));
                    $flagFile = $opportunityImagePath . 'flags/' . $code . '.svg';
                    $artFile = $opportunityImagePath . $code . '.webp';
                    $hasFlag = $code !== '' && file_exists(public_path($flagFile));
                    $hasArt = $code !== '' && file_exists(public_path($artFile));
                    $accent = $opportunityAccents[$code]
                        ?? $opportunityAccentCycle[$loop->index % count($opportunityAccentCycle)];
                    $coursesCount = $destination['courses_count'] ?? 1;
                    $pathway = ($destination['pathway'] ?? '') ?: ($destination['description'] ?? '');
                @endphp
                <a class="international-opportunity-card" href="{{ $url }}"
                    @if ($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                    @if ($hasArt)
                        <img class="international-opportunity-art" src="{{ asset($artFile) }}" alt="" loading="lazy">
                    @elseif ($hasFlag)
                        <img class="international-opportunity-art is-flag" src="{{ asset($flagFile) }}" alt="" loading="lazy">
                    @endif
                    <svg class="international-opportunity-wave" viewBox="0 0 445 56" preserveAspectRatio="none"
                        aria-hidden="true" focusable="false">
                        <defs>
                            <linearGradient id="io-wave-{{ $loop->index }}" x1="0" x2="1">
                                <stop offset="0" stop-color="{{ $accent[0] }}" />
                                <stop offset=".5" stop-color="{{ $accent[1] }}" />
                                <stop offset="1" stop-color="{{ $accent[2] }}" />
                            </linearGradient>
                        </defs>
                        <path d="M0 34C2 46 8 51 24 51C290 50 405 47 445 0V56H0Z" fill="url(#io-wave-{{ $loop->index }})" />
                    </svg>

                    <span class="international-opportunity-card-main">
                        <span class="international-opportunity-flag" aria-hidden="true">
                            @if ($hasFlag)
                                <img src="{{ asset($flagFile) }}" alt="" loading="lazy">
                            @else
                                {{ $destination['flag'] ?? '' }}
                            @endif
                        </span>
                        <span class="international-opportunity-country">
                            <span class="international-opportunity-code">{{ $destination['code'] ?? '' }}</span>
                            <strong>{{ $destination['name'] ?? '' }}</strong>
                        </span>
                        <span class="international-opportunity-course-count">
                            {{ $coursesCount }} {{ $coursesCount == 1 ? __('course') : __('courses') }}
                        </span>
                    </span>

                    <span class="international-opportunity-card-details">
                        @if (!empty($destination['course_name']))
                            <span class="international-opportunity-course">{{ $destination['course_name'] }}</span>
                        @endif
                        @foreach (['salary', 'local_income'] as $incomeField)
                            @if (!empty($destination[$incomeField]))
                                <span class="international-opportunity-income">
                                    <svg viewBox="0 0 12 12" aria-hidden="true" focusable="false">
                                        <path d="M1.5 10.5 10 2M4 1.7h6.3V8" fill="none" stroke="currentColor" stroke-width="1.8" />
                                    </svg>
                                    {{ $opportunityRange($destination[$incomeField]) }}
                                </span>
                            @endif
                        @endforeach
                        @foreach ($destination['custom_fields'] ?? [] as $customField)
                            @if (!empty($customField['label']) || !empty($customField['value']))
                                <span class="international-opportunity-custom">
                                    @if (!empty($customField['label'])){{ $customField['label'] }}: @endif
                                    {{ $customField['value'] ?? '' }}
                                </span>
                            @endif
                        @endforeach
                    </span>

                    @if ($pathway)
                        <span class="international-opportunity-pathway">
                            {{ $pathway }}
                            <svg class="international-opportunities-arrow" viewBox="0 0 18 16" aria-hidden="true" focusable="false">
                                <path d="M1 8h15.5M10 1.5 16.5 8 10 14.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>

<style>
    .international-opportunities {
        --io-navy: #060b45;
        --io-blue: #1a1fc4;
        --io-text: #45507a;
        position: relative;
        overflow: hidden;
        padding-bottom: 60px;
        color: var(--io-navy);
        font-family: 'Inter', var(--tg-body-font-family, sans-serif);
        background:
            radial-gradient(circle at 100% 100%, #dcdcfd 0, #e6e7fe 210px, transparent 211px),
            linear-gradient(180deg, #f8faff 0%, #f1f5ff 45%, #f3f6ff 100%);
    }

    /* Hero: the artwork is 976x458 and fills the right 63.5% of the section */
    .international-opportunities-hero {
        position: relative;
        display: flex;
        align-items: center;
        min-height: min(29.8vw, 600px);
        padding: 40px 0 34px;
    }

    .international-opportunities-hero > .container {
        position: relative;
        z-index: 1;
    }

    .international-opportunities-visual {
        position: absolute;
        inset: 0 0 0 auto;
        width: min(63.5vw, 1280px);
        -webkit-mask-image: linear-gradient(to right, transparent, #000 9%), linear-gradient(to top, transparent, #000 3%);
        mask-image: linear-gradient(to right, transparent, #000 9%), linear-gradient(to top, transparent, #000 3%);
        -webkit-mask-composite: source-in;
        mask-composite: intersect;
    }

    .international-opportunities-visual img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        /* object-position: right bottom; */
    }

    .international-opportunities-copy {
        max-width: 670px;
    }

    .international-opportunities-kicker {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        padding: 9px 22px 9px 20px;
        color: var(--io-blue);
        font-size: 16px;
        font-weight: 600;
        line-height: 1.6;
        background: linear-gradient(90deg, #e9eefe, #f6f8ff);
        border: 1px solid #dde5fd;
        border-radius: 999px;
        box-shadow: 0 4px 14px rgba(60, 80, 220, .07);
    }

    .international-opportunities-kicker i {
        font-size: 1.5em;
    }

    .international-opportunities-copy h2 {
        margin: 0 0 24px;
        color: var(--io-navy);
        font-family: inherit;
        font-size: clamp(32px, 3.9vw, 62px);
        font-weight: 600;
        letter-spacing: -.035em;
        line-height: 1.02;
    }

    .international-opportunities-accent {
        color: #0a2fd0;
        background: linear-gradient(90deg, #0a3fd0, #1010c8);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .international-opportunities-underline {
        position: relative;
        display: inline-block;
    }

    .international-opportunities-underline svg {
        position: absolute;
        bottom: -.13em;
        left: 0;
        width: 100%;
        height: .14em;
    }

    .international-opportunities-copy p {
        max-width: 600px;
        margin: 0;
        color: var(--io-text);
        font-family: inherit;
        font-size: clamp(16px, 1.25vw, 19px);
        font-weight: 500;
        line-height: 1.58;
    }

    .international-opportunities-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px 16px;
        margin-top: 22px;
    }

    .international-opportunities-primary,
    .international-opportunities-secondary {
        display: inline-flex;
        min-height: 60px;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 12px 24px;
        border-radius: 999px;
        font-size: 17px;
        font-weight: 600;
        letter-spacing: -.02em;
        line-height: 1.2;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
    }

    .international-opportunities-primary {
        color: #fff;
        background: linear-gradient(100deg, #0750dc 0%, #1a22cf 50%, #7a1be8 100%);
        box-shadow: 0 10px 22px rgba(43, 40, 210, .28);
    }

    .international-opportunities-secondary {
        color: #1414a8;
        background: #fff;
        border: 2px solid #2a2fd0;
    }

    .international-opportunities-primary i,
    .international-opportunities-secondary i {
        font-size: 1.2em;
    }

    .international-opportunities-primary:hover,
    .international-opportunities-primary:focus {
        color: #fff;
        box-shadow: 0 14px 28px rgba(43, 40, 210, .38);
        transform: translateY(-2px);
    }

    .international-opportunities-secondary:hover,
    .international-opportunities-secondary:focus {
        color: #1414a8;
        background: #eef1ff;
        transform: translateY(-2px);
    }

    .international-opportunities a:focus-visible {
        outline: 3px solid #7a86ff;
        outline-offset: 3px;
    }

    /* Cards */
    .international-opportunities-destinations {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        scroll-margin-top: 110px;
    }

    .international-opportunity-card {
        position: relative;
        display: flex;
        flex: 0 0 calc((100% - 40px) / 3);
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
        min-height: 240px;
        padding: 22px 20px 16px;
        overflow: hidden;
        color: var(--io-navy);
        background: #fdfdff;
        border-radius: 20px;
        box-shadow: 0 0 0 1px #e3e9fd, 0 10px 24px rgba(74, 92, 220, .13);
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .international-opportunity-card:hover,
    .international-opportunity-card:focus-visible {
        color: var(--io-navy);
        box-shadow: 0 0 0 1px #cfd9fd, 0 18px 34px rgba(74, 92, 220, .24);
        transform: translateY(-4px);
    }

    .international-opportunity-art {
        position: absolute;
        right: 0;
        bottom: 0;
        width: auto;
        max-width: 50%;
        height: 100%;
        object-fit: cover;
        object-position: right bottom;
        -webkit-mask-image: linear-gradient(to right, transparent, #000 38%);
        mask-image: linear-gradient(to right, transparent, #000 38%);
    }

    .international-opportunity-art.is-flag {
        width: 50%;
        object-position: center;
        opacity: .16;
    }

    .international-opportunity-wave {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 23.5%;
    }

    .international-opportunity-card-main,
    .international-opportunity-card-details,
    .international-opportunity-pathway {
        position: relative;
        z-index: 1;
    }

    .international-opportunity-card-main {
        display: flex;
        width: 100%;
        align-items: flex-start;
        gap: 14px;
    }

    .international-opportunity-flag {
        display: flex;
        flex: 0 0 auto;
        margin-top: 3px;
        font-size: 38px;
        line-height: 1;
    }

    .international-opportunity-flag img {
        width: 50px;
        height: 40px;
        object-fit: cover;
        border-radius: 7px;
        box-shadow: 0 0 0 1px rgba(130, 145, 220, .28), 0 2px 6px rgba(60, 70, 160, .14);
    }

    .international-opportunity-country {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        min-width: 0;
    }

    .international-opportunity-code {
        font-size: 17px;
        font-weight: 600;
        line-height: 1.3;
    }

    .international-opportunity-country strong {
        font-size: 22px;
        font-weight: 600;
        letter-spacing: -.03em;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .international-opportunity-course-count {
        flex: 0 0 auto;
        margin-top: -8px;
        padding: 8px 17px;
        color: #2a1fd0;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: -.02em;
        line-height: 1.5;
        white-space: nowrap;
        background: #e4e4fd;
        border-radius: 999px;
    }

    .international-opportunity-card-details {
        display: flex;
        flex-direction: column;
        margin: 9px 0 11px;
        max-width: 72%;
        font-size: 17px;
        font-weight: 500;
        letter-spacing: -.015em;
        line-height: 27px;
    }

    .international-opportunity-course {
        margin-bottom: 3px;
        color: var(--io-text);
        font-size: 18px;
    }

    .international-opportunity-income {
        display: flex;
        align-items: baseline;
        gap: 9px;
        color: var(--io-blue);
    }

    .international-opportunity-income svg {
        flex: 0 0 12px;
        width: 12px;
        height: 12px;
        color: #6a2be8;
    }

    .international-opportunity-custom {
        color: var(--io-text);
        font-size: 15px;
    }

    .international-opportunity-pathway {
        display: inline-flex;
        max-width: 100%;
        align-items: center;
        gap: 13px;
        margin-top: auto;
        padding: 8px 15px 8px 16px;
        color: #14128a;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: -.025em;
        line-height: 1.4;
        background: rgba(250, 251, 255, .94);
        border: 2px solid #e0e6fc;
        border-radius: 999px;
    }

    .international-opportunities-arrow {
        flex: 0 0 auto;
        width: 17px;
        height: 15px;
    }

    .international-opportunity-pathway svg {
        color: #2a2be0;
        transition: transform .2s ease;
    }

    .international-opportunity-card:hover .international-opportunity-pathway svg {
        transform: translateX(4px);
    }

    [dir="rtl"] .international-opportunity-card-details,
    [dir="rtl"] .international-opportunity-country {
        text-align: start;
    }

    @media (max-width: 1399px) {
        .international-opportunities-copy {
            max-width: 580px;
        }

        .international-opportunity-art {
            max-width: 44%;
        }

        .international-opportunities-primary,
        .international-opportunities-secondary {
            min-height: 52px;
            padding: 10px 18px;
            font-size: 15px;
        }
    }

    @media (max-width: 1199px) {
        .international-opportunities-copy {
            max-width: 430px;
        }

        /* Keep the full artwork so the nurse stays clear of the copy */
        .international-opportunities-visual {
            top: auto;
            aspect-ratio: 976 / 458;
            -webkit-mask-image: linear-gradient(to bottom, transparent, #000 9%, #000 97%, transparent);
            mask-image: linear-gradient(to bottom, transparent, #000 9%, #000 97%, transparent);
        }

        .international-opportunity-card {
            flex-basis: calc((100% - 20px) / 2);
        }
    }

    /* Tablet and mobile: copy, then artwork, then cards */
    @media (max-width: 991px) {
        .international-opportunities-hero {
            display: block;
            min-height: 0;
            padding: 44px 0 0;
        }

        .international-opportunities-copy {
            max-width: 640px;
        }

        .international-opportunities-copy h2 {
            font-size: clamp(32px, 7vw, 52px);
        }

        .international-opportunities-visual {
            position: relative;
            inset: auto;
            width: 100%;
            margin-top: -10px;
        }

        .international-opportunities-destinations {
            margin-top: 10px;
        }

        .international-opportunity-card {
            padding: 20px 16px 16px;
        }

        .international-opportunity-card-main {
            gap: 12px;
        }

        .international-opportunity-country strong {
            font-size: 20px;
        }

        .international-opportunity-course-count {
            margin-top: -4px;
            padding: 6px 12px;
            font-size: 14px;
        }

        .international-opportunity-card-details {
            font-size: 16px;
        }

        .international-opportunity-course {
            font-size: 16px;
        }

        .international-opportunity-pathway {
            font-size: 15px;
        }
    }

    @media (max-width: 767px) {
        .international-opportunities {
            padding-bottom: 44px;
        }

        .international-opportunities-visual {
            aspect-ratio: 660 / 458;
            margin-top: 6px;
        }

        .international-opportunities-destinations {
            gap: 16px;
        }

        .international-opportunity-card {
            flex-basis: 100%;
        }
    }

    @media (max-width: 575px) {
        .international-opportunities-kicker {
            padding: 7px 16px;
            font-size: 14px;
        }

        .international-opportunities-copy h2 {
            font-size: clamp(30px, 9.4vw, 42px);
            line-height: 1.08;
        }

        .international-opportunities-primary,
        .international-opportunities-secondary {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .international-opportunities a,
        .international-opportunity-pathway svg {
            transition: none;
        }
    }
</style>
