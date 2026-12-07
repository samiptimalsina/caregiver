@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['home_page']['seo_title'])
@section('meta_description', $seo_setting['home_page']['seo_description'])
@section('meta_keywords', '')

@push('styles')
    <style>
        .home_business .business-category-area,
        .home_business .features__area-seven,
        .home_business.courses-area-six,
        .home_business .instructor-premium,
        .home_business .business-testimonial-section,
        .home_business .business-home-blog-section,
        .home_business .home-gallery-section {
            padding-top: 48px;
            padding-bottom: 48px;
        }

        .home_business .home-gallery-section {
            background: color-mix(in srgb, var(--tg-theme-primary) 4%, #fff);
        }

        .home_business .home-gallery-heading {
            margin-bottom: 36px;
        }

        .home_business .business-home-blog-section .post-tag-four {
            display: inline-flex;
            align-items: center;
            padding: 8px 13px;
            border: 1px solid #d7e5ff;
            border-radius: 999px;
            background: #eff5ff;
            color: #17418b;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            transition: color .2s ease, background-color .2s ease, border-color .2s ease;
        }

        .home_business .business-home-blog-section .post-tag-four:hover,
        .home_business .business-home-blog-section .post-tag-four:focus-visible {
            border-color: var(--tg-theme-primary);
            background: var(--tg-theme-primary);
            color: #fff;
        }

        .home_business .home-gallery-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 14px;
            padding: 8px 17px;
            border-radius: 30px;
            background: color-mix(in srgb, var(--tg-theme-primary) 10%, #fff);
            color: var(--tg-theme-primary);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .home_business .home-gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            grid-auto-rows: 220px;
            gap: 16px;
        }

        .home_business .home-gallery-item {
            position: relative;
            min-width: 0;
            overflow: hidden;
            border: 4px solid #fff;
            border-radius: 22px;
            box-shadow: 0 12px 28px color-mix(in srgb, var(--tg-theme-primary) 12%, transparent);
        }

        .home_business .home-gallery-grid.has-feature .home-gallery-item:first-child {
            grid-row: span 2;
        }

        .home_business .home-gallery-item img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .home_business .home-gallery-item:hover img {
            transform: scale(1.04);
        }

        .home_business .home-gallery-caption {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            padding: 35px 18px 16px;
            background: linear-gradient(transparent, rgba(14, 36, 76, .78));
            color: #fff;
            font-size: 16px;
            font-weight: 600;
        }

        .home_business .home-gallery-more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
            padding: 12px 22px;
            border: 1px solid var(--tg-theme-primary);
            border-radius: 30px;
            color: var(--tg-theme-primary);
            font-weight: 600;
            text-decoration: none;
            transition: color .2s ease, background-color .2s ease;
        }

        .home_business .home-gallery-more:hover {
            background: var(--tg-theme-primary);
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .home_business .home-gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                grid-auto-rows: 220px;
            }
        }

        @media (max-width: 575.98px) {
            .home_business .business-category-area,
            .home_business .features__area-seven,
            .home_business.courses-area-six,
            .home_business .instructor-premium,
            .home_business .business-testimonial-section,
            .home_business .business-home-blog-section {
                padding-top: 36px;
                padding-bottom: 36px;
            }

            .home_business .home-gallery-section {
                padding-top: 36px;
                padding-bottom: 36px;
            }

            .home_business .home-gallery-grid {
                grid-template-columns: 1fr;
                grid-auto-rows: 230px;
            }

            .home_business .home-gallery-grid.has-feature .home-gallery-item:first-child {
                grid-row: auto;
            }
        }
    </style>
@endpush

@section('contents')
    @if ($sectionSetting?->hero_section)
        <!-- banner-area -->
        @include('frontend.home.business.sections.banner-area')
        <!-- banner-area-end -->
    @endif
    @if ($sectionSetting?->brands_section)
        <!-- brand-area -->
        @include('frontend.home.business.sections.brand-area')
        <!-- brand-area-end -->
    @endif
    @if ($sectionSetting?->top_category_section)
        <!-- categories-area -->
        @include('frontend.home.business.sections.category-area')
        <!-- categories-area-end -->
    @endif
    @if ($sectionSetting?->our_features_section)
        <!-- features-area -->
        @include('frontend.home.business.sections.features-area')
        <!-- features-area-end -->
    @endif
    @if ($sectionSetting?->about_section)
        <!-- about-area -->
        @include('frontend.home.business.sections.about-area')
        <!-- about-area-end -->
    @endif
    @if ($sectionSetting?->featured_course_section)
        <!-- course-area -->
        @include('frontend.home.business.sections.course-area')
        <!-- course-area-end -->
    @endif

    @if ($sectionSetting?->featured_instructor_section && $featuredInstructorSection?->show_on_homepage)
        <!-- instructor-area -->
        @include('frontend.home.business.sections.instructor-area')
        <!-- instructor-area-end -->
    @endif
    @if ($sectionSetting?->testimonial_section)
        <!-- testimonial-area -->
        @include('frontend.home.business.sections.testimonial-area')
        <!-- testimonial-area-end -->
    @endif

    @if ($sectionSetting?->news_letter_section)
        <!-- newsletter-area -->
        @include('frontend.home.business.sections.newsletter-area')
        <!-- newsletter-area-end -->
    @endif

    @if ($sectionSetting?->latest_blog_section)
        <!-- blog-area -->
        @include('frontend.home.business.sections.blog-area')
        <!-- blog-area-end -->
    @endif

    @if ($homeGalleryItems->isNotEmpty())
        @include('frontend.home.business.sections.gallery-area')
    @endif
@endsection
