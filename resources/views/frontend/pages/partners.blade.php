@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['partners_page']['seo_title'] ?? __('Our Partners'))
@section('meta_description', $seo_setting['partners_page']['seo_description'] ?? __('Organizations and partners working with us.'))

@section('contents')
    <x-frontend.breadcrumb :title="__('Our Partners')" :links="[['url' => route('home'), 'text' => __('Home')], ['url' => '', 'text' => __('Our Partners')]]" />

    <section class="partner-list-section section-py-120">
        <div class="container">
            <header class="partner-list-heading">
                <span class="partner-list-kicker">{{ __('Our Network') }}</span>
                <h1>{{ __('Our Partners') }}</h1>
                <p>{{ __('We are proud to collaborate with organizations that share our commitment to quality, compassion, and excellence.') }}</p>
            </header>

            <div class="partner-list-grid">
                @forelse ($partners as $partner)
                    <a class="partner-list-card"
                        href="{{ str_starts_with($partner->url, 'http://') || str_starts_with($partner->url, 'https://') ? $partner->url : url($partner->url) }}"
                        target="_blank" rel="noopener noreferrer">
                        <img src="{{ asset($partner->image) }}" alt="{{ $partner->name }}" loading="lazy">
                    </a>
                @empty
                    <div class="partner-list-empty">
                        <p>{{ __('Our partners will be listed here soon.') }}</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">{{ $partners->links() }}</div>
        </div>
    </section>

    <style>
        .partner-list-section {
            padding-top: 72px;
            padding-bottom: 88px;
        }

        .partner-list-heading {
            max-width: 680px;
            margin: 0 auto 40px;
            text-align: center;
        }

        .partner-list-kicker {
            display: inline-block;
            margin-bottom: 12px;
            padding: 6px 16px;
            color: var(--tg-theme-primary);
            background: color-mix(in srgb, var(--tg-theme-primary) 10%, white);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .partner-list-heading h1 {
            margin: 0 0 14px;
            color: var(--tg-heading-color, #12285b);
            font-size: clamp(26px, 3vw, 36px);
            font-weight: 700;
        }

        .partner-list-heading p {
            margin: 0;
            color: var(--tg-body-color, #62708b);
            font-size: 16px;
            line-height: 1.7;
        }

        .partner-list-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            max-width: 960px;
            margin: 0 auto;
        }

        .partner-list-card {
            display: grid;
            min-width: 0;
            aspect-ratio: 1;
            place-items: center;
            padding: 28px;
            background: #fff;
            border: 1px solid color-mix(in srgb, var(--tg-theme-primary) 14%, #e9edf5);
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(27, 47, 79, .06);
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .partner-list-card:hover,
        .partner-list-card:focus-visible {
            border-color: color-mix(in srgb, var(--tg-theme-primary) 45%, transparent);
            box-shadow: 0 12px 26px rgba(27, 47, 79, .11);
            transform: translateY(-3px);
        }

        .partner-list-card:focus-visible {
            outline: 2px solid var(--tg-theme-primary);
            outline-offset: 3px;
        }

        .partner-list-card img {
            display: block;
            width: 100%;
            max-width: 150px;
            max-height: 100px;
            object-fit: contain;
        }

        .partner-list-empty {
            grid-column: 1 / -1;
            text-align: center;
        }

        @media (min-width: 576px) {
            .partner-list-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 992px) {
            .partner-list-grid {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .partner-list-section {
                padding-top: 48px;
                padding-bottom: 56px;
            }

            .partner-list-grid {
                gap: 14px;
            }

            .partner-list-card {
                padding: 18px;
                border-radius: 13px;
            }
        }
    </style>
@endsection
