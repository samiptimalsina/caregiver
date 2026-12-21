<section class="international-opportunities" id="career-destinations" aria-label="{{ $internationalOpportunities['title'] }}">
    <div class="container">
        <div class="international-opportunities-destinations">
            @foreach ($internationalOpportunities['country_cards'] as $destination)
                @php
                    $url = $destination['url'] ?? '#';
                    $isExternal = preg_match('/^https?:\/\//i', $url);
                @endphp
                <a class="international-opportunity-card"
                    href="{{ $url ?: '#' }}"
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

    .international-opportunities-destinations {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px 16px;
    }

    .international-opportunity-card {
        display: grid;
        grid-template-columns: 72px minmax(0, 1fr);
        min-height: 130px;
        padding: 20px 18px 14px;
        color: #172033;
        background: #fff;
        border: 1px solid #ececef;
        border-radius: 8px;
        box-shadow: 0 2px 7px rgba(17, 24, 39, .13);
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
        display: contents;
    }

    .international-opportunity-flag {
        display: grid;
        width: 58px;
        height: 58px;
        grid-row: 1;
        align-items: center;
        justify-items: center;
        overflow: hidden;
        background: #fff;
        border: 1px solid #ececef;
        border-radius: 50%;
        box-shadow: 0 2px 5px rgba(17, 24, 39, .12);
        font-family: "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", sans-serif;
        font-size: 38px;
        line-height: 1;
    }

    .international-opportunity-country {
        display: grid;
        grid-column: 2;
        grid-row: 1;
        align-content: start;
        min-width: 0;
    }

    .international-opportunity-code {
        color: #3327a3;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.2;
    }

    .international-opportunity-country strong {
        overflow: hidden;
        color: #152033;
        font-size: 15px;
        line-height: 1.2;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .international-opportunity-course-count {
        grid-column: 3;
        grid-row: 1;
        align-self: start;
        justify-self: end;
        margin-top: -2px;
        padding: 4px 8px;
        color: #19a271;
        background: #eaf9f3;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .international-opportunity-card-main {
        grid-column: 1 / -1;
        grid-template-columns: 72px minmax(0, 1fr) auto;
    }

    .international-opportunity-card-details {
        display: flex;
        grid-column: 2;
        grid-row: 2;
        flex-direction: column;
        gap: 2px;
        margin-top: 0;
        padding-left: 0;
        color: #667085;
        font-size: 11px;
        line-height: 1.38;
    }

    .international-opportunity-card-details .international-opportunity-positive {
        color: #0878c9;
    }

    .international-opportunity-card-details .international-opportunity-local {
        color: #0878c9;
    }

    @media (max-width: 991px) {
        .international-opportunities-destinations {
            grid-template-columns: repeat(2, minmax(0, 1fr));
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
