@extends('frontend.layouts.master')

@section('meta_title', ($category->translation_name ?: $category->slug) . ' | ' . __('Services'))
@section('meta_description', $category->translation_description ?: __('Explore courses and learning paths in :category.', ['category' => $category->translation_name ?: $category->slug]))

@push('styles')
    <style>
        .service-category-page {
            --service-primary: var(--tg-theme-primary);
            --service-secondary: var(--tg-theme-secondary);
            --service-primary-soft: color-mix(in srgb, var(--service-primary) 10%, white);
            --service-secondary-soft: color-mix(in srgb, var(--service-secondary) 9%, white);
            --service-primary-border: color-mix(in srgb, var(--service-primary) 18%, white);
            --service-ink: var(--tg-heading-color, #12285b);
            --service-muted: var(--tg-body-color, #62708b);
            color: var(--service-ink);
        }

        .service-category-hero {
            position: relative;
            overflow: hidden;
            padding: 82px 0 74px;
            background:
                radial-gradient(circle at 5% 10%, color-mix(in srgb, var(--service-primary) 16%, transparent), transparent 30%),
                linear-gradient(120deg, white 0%, var(--service-primary-soft) 64%, var(--service-secondary-soft) 100%);
        }

        .service-category-hero::after {
            position: absolute;
            top: -190px;
            right: -100px;
            width: 540px;
            height: 540px;
            border: 1px solid color-mix(in srgb, var(--service-primary) 18%, transparent);
            border-radius: 50%;
            box-shadow: 0 0 0 35px color-mix(in srgb, var(--service-primary) 4%, transparent), 0 0 0 75px color-mix(in srgb, var(--service-secondary) 3%, transparent);
            content: "";
            pointer-events: none;
        }

        .service-category-hero-content {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(280px, .9fr);
            align-items: center;
            gap: 48px;
        }

        .service-category-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 20px;
            padding: 9px 15px;
            border-radius: 30px;
            background: #fff;
            color: var(--service-primary);
            font-size: 13px;
            font-weight: 700;
        }

        .service-category-eyebrow img {
            width: 22px;
            height: 22px;
            object-fit: contain;
        }

        .service-category-hero h1 {
            max-width: 650px;
            margin: 0 0 18px;
            color: var(--service-ink);
            font-size: 56px;
            font-weight: 800;
            letter-spacing: 0;
            line-height: 1.05;
        }

        .service-category-hero p {
            max-width: 570px;
            margin: 0 0 26px;
            color: var(--service-muted);
            font-size: 18px;
            line-height: 1.65;
        }

        .service-category-hero-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 20px;
            border-radius: 28px;
            background: linear-gradient(110deg, var(--service-primary), var(--service-secondary));
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 24px color-mix(in srgb, var(--service-primary) 26%, transparent);
        }

        .service-category-hero-link:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        .service-category-hero-image {
            position: relative;
            height: 350px;
            overflow: hidden;
            border: 7px solid #fff;
            border-radius: 42% 42% 24px 24px;
            background: linear-gradient(135deg, var(--service-primary-soft), var(--service-secondary-soft));
            box-shadow: 0 20px 50px color-mix(in srgb, var(--service-primary) 18%, transparent);
        }

        .service-category-hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .service-category-hero-image .service-category-icon {
            position: absolute;
            right: 18px;
            bottom: 18px;
            display: grid;
            width: 66px;
            height: 66px;
            place-items: center;
            border: 4px solid #fff;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--service-primary), var(--service-secondary));
        }

        .service-category-icon img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .service-category-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .service-category-stat {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid var(--service-primary-border);
            border-radius: 24px;
            background: rgba(255, 255, 255, .8);
            color: var(--service-ink);
            font-size: 14px;
            font-weight: 600;
        }

        .service-category-stat i {
            color: var(--service-primary);
        }

        .service-category-section {
            padding: 70px 0;
        }

        .service-category-section + .service-category-section {
            padding-top: 12px;
        }

        .service-category-description-section {
            padding: 48px 0;
        }

        .service-category-description {
            max-width: 960px;
            margin: 0 auto;
            color: var(--service-muted);
            font-size: 17px;
            line-height: 1.8;
        }

        .service-category-description > :last-child {
            margin-bottom: 0;
        }

        .service-category-description h2,
        .service-category-description h3,
        .service-category-description h4 {
            margin: 24px 0 12px;
            color: var(--service-ink);
            font-weight: 700;
        }

        .service-category-description ul,
        .service-category-description ol {
            padding-left: 24px;
        }

        .service-category-heading {
            max-width: 720px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .service-category-heading .kicker {
            display: inline-block;
            margin-bottom: 8px;
            color: var(--service-primary);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .service-category-heading h2 {
            margin: 0 0 10px;
            font-size: 36px;
            font-weight: 750;
        }

        .service-category-heading p {
            margin: 0;
            color: var(--service-muted);
        }

        .service-series-card {
            display: flex;
            min-height: 170px;
            height: 100%;
            align-items: center;
            gap: 18px;
            padding: 22px;
            border: 1px solid var(--service-primary-border);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 10px 28px color-mix(in srgb, var(--service-primary) 8%, transparent);
            color: inherit;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .service-series-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px color-mix(in srgb, var(--service-primary) 16%, transparent);
            color: inherit;
        }

        .service-series-icon {
            display: grid;
            width: 62px;
            height: 62px;
            flex: 0 0 62px;
            place-items: center;
            border-radius: 8px;
            background: var(--service-primary-soft);
        }

        .service-series-icon img {
            max-width: 38px;
            max-height: 38px;
            object-fit: contain;
        }

        .service-series-card h3 {
            margin: 0 0 6px;
            font-size: 19px;
            font-weight: 700;
        }

        .service-series-card span {
            color: var(--service-muted);
            font-size: 14px;
        }

        .service-category-courses {
            padding: 72px 0;
            background: linear-gradient(180deg, var(--service-primary-soft), var(--service-secondary-soft));
        }

        .service-category-courses .courses__item {
            height: 100%;
            overflow: hidden;
            border: 1px solid var(--service-primary-border);
            border-radius: 18px;
            box-shadow: 0 12px 30px color-mix(in srgb, var(--service-primary) 9%, transparent);
        }

        .service-category-courses .row > [class*="col-"] {
            flex: 0 0 33.333%;
            max-width: 33.333%;
        }

        .service-category-empty {
            padding: 36px 20px;
            border: 1px dashed color-mix(in srgb, var(--service-secondary) 42%, white);
            border-radius: 18px;
            color: var(--service-muted);
            text-align: center;
        }

        .service-category-parent-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: var(--service-primary);
            font-weight: 600;
            text-decoration: none;
        }

        @media (max-width: 991.98px) {
            .service-category-courses .row > [class*="col-"] {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        @media (max-width: 767.98px) {
            .service-category-hero {
                padding: 56px 0;
            }

            .service-category-hero h1 {
                font-size: 42px;
            }

            .service-category-hero-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .service-category-hero-image {
                height: 280px;
                border-radius: 30px;
            }

            .service-category-section,
            .service-category-courses {
                padding: 52px 0;
            }
        }

        @media (max-width: 575.98px) {
            .service-category-hero h1 {
                font-size: 36px;
            }

            .service-category-heading h2 {
                font-size: 30px;
            }

            .service-category-courses .row > [class*="col-"] {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
@endpush

@section('contents')
    <div class="service-category-page">
        <x-frontend.breadcrumb
            :title="$category->translation_name ?: $category->slug"
            :links="array_filter([
                ['url' => route('home'), 'text' => __('Home')],
                $parentCategory ? ['url' => route('services.show', ['slug' => $parentCategory->slug]), 'text' => $parentCategory->translation_name ?: $parentCategory->slug] : null,
                ['url' => '', 'text' => $category->translation_name ?: $category->slug],
            ])"
        />

        <section class="service-category-hero">
            <div class="container service-category-hero-content">
                <div>
                    <span class="service-category-eyebrow">
                        @if ($category->icon)
                            <img src="{{ asset($category->icon) }}" alt="">
                        @endif
                        {{ __('Explore our learning paths') }}
                    </span>
                    <h1>{{ $category->translation_name ?: $category->slug }}</h1>
                    <p>{{ __('Discover courses, build practical skills, and find the right learning path in :category.', ['category' => $category->translation_name ?: $category->slug]) }}</p>
                    <a class="service-category-hero-link" href="#category-courses">
                        {{ __('Explore Courses') }} <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <div class="service-category-stats">
                        <span class="service-category-stat">
                            <i class="fas fa-book-open" aria-hidden="true"></i>
                            {{ trans_choice('{0}:count courses|{1}:count course|[2,*]:count courses', $courses->total(), ['count' => $courses->total()]) }}
                        </span>
                        @if ($subCategories->isNotEmpty())
                            <span class="service-category-stat">
                                <i class="fas fa-layer-group" aria-hidden="true"></i>
                                {{ trans_choice('{0}:count learning paths|{1}:count learning path|[2,*]:count learning paths', $subCategories->count(), ['count' => $subCategories->count()]) }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="service-category-hero-image">
                    @if ($category->cover_image)
                        <img src="{{ asset($category->cover_image) }}" alt="{{ $category->translation_name ?: $category->slug }}">
                    @elseif ($courses->first()?->thumbnail)
                        <img src="{{ asset($courses->first()->thumbnail) }}" alt="{{ $category->translation_name ?: $category->slug }}">
                    @else
                        <div class="h-100 w-100" aria-hidden="true"></div>
                    @endif
                    @if ($category->icon)
                        <span class="service-category-icon">
                            <img src="{{ asset($category->icon) }}" alt="">
                        </span>
                    @endif
                </div>
            </div>
        </section>

        @if ($category->translation_description)
            <section class="service-category-description-section">
                <div class="container">
                    <div class="service-category-description">
                        {!! clean(processText($category->translation_description)) !!}
                    </div>
                </div>
            </section>
        @endif

        @if ($parentCategory)
            <section class="service-category-section pb-0">
                <div class="container">
                    <a class="service-category-parent-link" href="{{ route('services.show', ['slug' => $parentCategory->slug]) }}">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        {{ __('Back to :category', ['category' => $parentCategory->translation_name ?: $parentCategory->slug]) }}
                    </a>
                </div>
            </section>
        @endif

        @if ($subCategories->isNotEmpty())
            <section class="service-category-section">
                <div class="container">
                    <div class="service-category-heading">
                        <span class="kicker">{{ __('Learning paths') }}</span>
                        <h2>{{ __('Explore :category', ['category' => $category->translation_name ?: $category->slug]) }}</h2>
                        <p>{{ __('Choose a focused area to find courses that match your goals.') }}</p>
                    </div>
                    <div class="row g-4">
                        @foreach ($subCategories as $subCategory)
                            <div class="col-lg-4 col-md-6">
                                <a class="service-series-card" href="{{ route('services.show', ['slug' => $subCategory->slug]) }}">
                                    <span class="service-series-icon">
                                        @if ($subCategory->icon)
                                            <img src="{{ asset($subCategory->icon) }}" alt="">
                                        @else
                                            <i class="fas fa-book-open" aria-hidden="true"></i>
                                        @endif
                                    </span>
                                    <div>
                                        <h3>{{ $subCategory->translation_name ?: $subCategory->slug }}</h3>
                                        <span>{{ trans_choice('{0}:count courses|{1}:count course|[2,*]:count courses', $subCategory->courses_count, ['count' => $subCategory->courses_count]) }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="service-category-courses" id="category-courses">
            <div class="container">
                <div class="service-category-heading">
                    <span class="kicker">{{ __('Start learning') }}</span>
                    <h2>{{ __('Courses in :category', ['category' => $category->translation_name ?: $category->slug]) }}</h2>
                    <p>{{ __('Browse available courses and choose the next step in your learning journey.') }}</p>
                </div>

                @if ($courses->isNotEmpty())
                    <div class="row g-4">
                        @include('frontend.partials.course-card', ['courses' => $courses])
                    </div>
                    <div class="mt-4">{{ $courses->links() }}</div>
                @else
                    <div class="service-category-empty">
                        <i class="fas fa-book-open mb-2" aria-hidden="true"></i>
                        <p class="mb-0">{{ __('There are no courses in this category yet. Please check back soon.') }}</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
