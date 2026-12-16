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
            padding-top: 28px;
            padding-bottom: 20px;
        }

        .home_business .home-gallery-section {
            background: color-mix(in srgb, var(--tg-theme-primary) 4%, #fff);
        }

        .home_business .business-home-blog-section {
            padding: 68px 0 74px;
            background: linear-gradient(180deg, #f8f8fc 0%, #fff 100%);
        }

        .home_business .business-home-blog-section .section__title {
            margin-bottom: 34px;
        }

        .home_business .business-home-blog-section .blog__post-item-five {
            height: calc(100% - 30px);
            border: 1px solid #e9e9f2;
            border-radius: 20px;
            box-shadow: 0 10px 28px rgba(25, 27, 64, .07);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .home_business .business-home-blog-section .blog__post-item-five:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(25, 27, 64, .12);
        }

        .home_business .business-home-blog-section .blog__post-thumb-five .shine__animate-link {
            height: 230px;
            overflow: hidden;
        }

        .home_business .business-home-blog-section .blog__post-thumb-five img {
            transition: transform .35s ease;
        }

        .home_business .business-home-blog-section .blog__post-item-five:hover .blog__post-thumb-five img {
            transform: scale(1.04);
        }

        .home_business .business-home-blog-section .blog__post-content-five {
            padding: 24px 28px 28px;
        }

        .home_business .business-home-blog-section .blog__post-content-five .title {
            margin-bottom: 16px;
            line-height: 1.35;
        }

        .home_business .faq__area {
            margin-top: 0;
            padding: 72px 0 88px;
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

            .home_business .business-home-blog-section {
                padding: 44px 0 52px;
            }

            .home_business .business-home-blog-section .blog__post-thumb-five .shine__animate-link {
                height: 210px;
            }

            .home_business .faq__area {
                padding: 48px 0 60px;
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

        .home_business .business-testimonial-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 72px 0 54px;
            background:
                radial-gradient(ellipse at 2% 0%, rgba(108, 76, 255, .09), transparent 28%),
                radial-gradient(ellipse at 100% 100%, rgba(108, 76, 255, .08), transparent 30%),
                #fcfbff;
        }

        .home_business .business-testimonial-section > .container {
            position: relative;
            z-index: 1;
        }

        .home_business .business-testimonial-decoration {
            position: absolute;
            z-index: 0;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(103, 58, 255, .08);
            border-radius: 50%;
            pointer-events: none;
        }

        .home_business .business-testimonial-decoration::before,
        .home_business .business-testimonial-decoration::after {
            position: absolute;
            border: 1px solid rgba(103, 58, 255, .07);
            border-radius: 50%;
            content: "";
        }

        .home_business .business-testimonial-decoration::before {
            inset: 26px;
        }

        .home_business .business-testimonial-decoration::after {
            inset: 54px;
        }

        .home_business .business-testimonial-decoration-left {
            top: -190px;
            left: -150px;
        }

        .home_business .business-testimonial-decoration-right {
            right: -160px;
            bottom: -205px;
        }

        .home_business .business-review-heading {
            max-width: 800px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .home_business .business-review-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            padding: 8px 18px;
            border-radius: 999px;
            background: #eee9ff;
            color: #4b1fdb;
            font-size: 15px;
            font-weight: 700;
        }

        .home_business .business-review-eyebrow i {
            font-size: 19px;
        }

        .home_business .business-review-heading h2 {
            margin: 0;
            color: #11183e;
            font-size: clamp(36px, 4vw, 52px);
            font-weight: 800;
            letter-spacing: -.035em;
            line-height: 1.06;
        }

        .home_business .business-review-heading h2 span {
            display: block;
            color: #5423e7;
        }

        .home_business .business-review-heading > p {
            max-width: 690px;
            margin: 15px auto 17px;
            color: #5b6282;
            font-size: 17px;
            line-height: 1.55;
        }

        .home_business .business-review-summary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: #171d42;
        }

        .home_business .business-review-summary-stars,
        .home_business .business-review-stars {
            display: inline-flex;
            gap: 3px;
            color: #ffb514;
        }

        .home_business .business-review-summary-stars {
            font-size: 22px;
        }

        .home_business .business-review-summary > strong {
            font-size: 20px;
            font-weight: 800;
        }

        .home_business .business-review-summary > strong span {
            font-size: 15px;
            font-weight: 600;
        }

        .home_business .business-review-summary-count {
            padding-left: 12px;
            border-left: 1px solid #d5d0ed;
            color: #5b6282;
            font-size: 15px;
        }

        .home_business .business-testimonial-carousel {
            position: relative;
            margin: 0 32px;
        }

        .home_business .business_testimonial {
            overflow: hidden;
            padding: 8px 2px 16px;
        }

        .home_business .business_testimonial .swiper-wrapper {
            align-items: stretch;
        }

        .home_business .business_testimonial .swiper-slide {
            display: flex;
            height: auto;
        }

        .home_business .business-review-card {
            position: relative;
            display: flex;
            width: 100%;
            min-height: 312px;
            flex-direction: column;
            padding: 22px 24px 18px;
            border: 1px solid #eeeafc;
            border-radius: 23px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(67, 45, 154, .08);
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .home_business .business_testimonial .swiper-slide-active .business-review-card {
            transform: translateY(-2px);
            border: 2px solid #7139f3;
            box-shadow: 0 16px 34px rgba(76, 37, 196, .15);
        }

        .home_business .business-review-quote-icon {
            position: absolute;
            top: 21px;
            right: 22px;
            color: #d7ccff;
            font-size: 28px;
        }

        .home_business .business-review-author {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-right: 28px;
        }

        .home_business .business-review-avatar {
            display: flex;
            width: 68px;
            height: 68px;
            flex: 0 0 68px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 50%;
            background: #eee9ff;
            color: #5423e7;
            font-size: 24px;
            font-weight: 800;
        }

        .home_business .business-review-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .home_business .business-review-author-details {
            min-width: 0;
        }

        .home_business .business-review-author-details h3 {
            overflow: hidden;
            margin: 0 0 3px;
            color: #11183e;
            font-size: 18px;
            font-weight: 750;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .home_business .business-review-author-details span {
            color: #5423e7;
            font-size: 14px;
        }

        .home_business .business-review-stars {
            margin-top: 12px;
            font-size: 20px;
        }

        .home_business .business-review-stars .is-empty {
            color: #ddd9eb;
        }

        .home_business .business-review-comment {
            display: -webkit-box;
            overflow: hidden;
            margin: 12px 0 16px;
            color: #202545;
            font-size: 16px;
            line-height: 1.5;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
        }

        .home_business .business-review-comment.is-expanded {
            display: block;
            overflow: visible;
            -webkit-line-clamp: unset;
        }

        .home_business .business-review-toggle {
            align-self: flex-start;
            margin: -8px 0 12px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #5423e7;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .home_business .business-review-toggle:hover,
        .home_business .business-review-toggle:focus-visible {
            color: #32119a;
            text-decoration: underline;
        }

        .home_business .business-review-category {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #e8e4f6;
            color: #5423e7;
            font-size: 14px;
            font-weight: 600;
        }

        .home_business .business-review-category i {
            font-size: 18px;
        }

        .home_business .business-testimonial-arrows {
            position: absolute;
            z-index: 3;
            top: 50%;
            right: -37px;
            left: -37px;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .home_business .business-testimonial-arrows button {
            display: inline-flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 7px 22px rgba(54, 35, 122, .16);
            color: #4d1fdb;
            font-size: 17px;
            transition: background-color .2s ease, color .2s ease, transform .2s ease;
            pointer-events: auto;
        }

        .home_business .business-testimonial-arrows button:hover {
            transform: scale(1.06);
            background: #5423e7;
            color: #fff;
        }

        .home_business .business-testimonial-pagination {
            position: static;
            display: flex;
            width: 100%;
            justify-content: center;
            gap: 7px;
            margin: 4px auto 28px;
        }

        .home_business .business-testimonial-pagination .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            margin: 0 !important;
            background: #c9c0f1;
            opacity: 1;
        }

        .home_business .business-testimonial-pagination .swiper-pagination-bullet-active {
            background: #5423e7;
        }

        .home_business .business-review-cta {
            display: flex;
            min-height: 112px;
            align-items: center;
            gap: 28px;
            margin: 0 5px;
            padding: 20px 34px;
            border-radius: 30px;
            background: linear-gradient(105deg, #eee9ff 0%, #f3efff 100%);
        }

        .home_business .business-review-cta-art {
            position: relative;
            display: flex;
            width: 160px;
            height: 72px;
            flex: 0 0 160px;
            align-items: center;
            justify-content: center;
            color: #5626e9;
        }

        .home_business .business-review-cta-bubble {
            font-size: 63px;
            filter: drop-shadow(0 5px 5px rgba(83, 37, 215, .12));
        }

        .home_business .business-review-cta-stars {
            position: absolute;
            top: 10px;
            left: 36px;
            display: flex;
            gap: 2px;
            color: #ffb514;
            font-size: 13px;
            transform: rotate(-8deg);
        }

        .home_business .business-review-cta-pen {
            position: absolute;
            right: 23px;
            bottom: 1px;
            color: #5423e7;
            font-size: 26px;
            transform: rotate(-35deg);
        }

        .home_business .business-review-cta-copy {
            flex: 1 1 auto;
            padding-left: 28px;
            border-left: 2px solid rgba(84, 35, 231, .36);
        }

        .home_business .business-review-cta-copy h3 {
            margin: 0 0 4px;
            color: #11183e;
            font-size: 21px;
            font-weight: 750;
        }

        .home_business .business-review-cta-copy p {
            margin: 0;
            color: #333a5d;
            font-size: 15px;
        }

        .home_business .business-review-cta-action {
            flex: 0 0 auto;
            margin: 0;
        }

        .home_business .business-review-cta-button {
            display: inline-flex;
            min-height: 54px;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 25px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(115deg, #6b20e9, #4212d5);
            box-shadow: 0 8px 17px rgba(78, 26, 219, .2);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .home_business .business-review-cta-button:hover,
        .home_business .business-review-cta-button:focus-visible {
            transform: translateY(-2px);
            box-shadow: 0 11px 22px rgba(78, 26, 219, .3);
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .home_business .business-testimonial-carousel {
                margin: 0 24px;
            }

            .home_business .business-review-card {
                padding: 20px;
            }

            .home_business .business-review-cta {
                gap: 18px;
                padding: 20px 24px;
            }

            .home_business .business-review-cta-art {
                width: 120px;
                flex-basis: 120px;
            }

            .home_business .business-review-cta-copy {
                padding-left: 20px;
            }
        }

        @media (max-width: 767.98px) {
            .home_business .business-testimonial-section {
                padding: 54px 0 40px;
            }

            .home_business .business-review-heading {
                margin-bottom: 24px;
            }

            .home_business .business-review-heading > p {
                font-size: 15px;
            }

            .home_business .business-review-summary {
                flex-wrap: wrap;
                gap: 7px 10px;
            }

            .home_business .business-review-summary-stars {
                font-size: 19px;
            }

            .home_business .business-review-summary-count {
                padding-left: 0;
                border-left: 0;
                flex-basis: 100%;
            }

            .home_business .business-testimonial-carousel {
                margin: 0;
            }

            .home_business .business_testimonial {
                padding: 6px 2px 12px;
            }

            .home_business .business-testimonial-arrows {
                position: static;
                justify-content: center;
                gap: 14px;
                margin-top: 12px;
                transform: none;
            }

            .home_business .business-testimonial-pagination {
                margin: 12px auto 22px;
            }

            .home_business .business-review-cta {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px 18px;
                margin: 0;
                padding: 20px;
                border-radius: 23px;
                text-align: center;
            }

            .home_business .business-review-cta-art {
                width: 100%;
                height: 58px;
                flex-basis: 100%;
            }

            .home_business .business-review-cta-copy {
                flex: 1 1 100%;
                padding: 0;
                border: 0;
            }

            .home_business .business-review-cta-copy h3 {
                font-size: 19px;
            }

            .home_business .business-review-cta-copy p {
                font-size: 14px;
            }

            .home_business .business-review-cta-action {
                flex-basis: 100%;
            }

            .home_business .business-review-cta-button {
                width: 100%;
                min-height: 50px;
            }
        }

        @media (max-width: 575.98px) {
            .home_business .business-review-heading h2 {
                font-size: 34px;
            }

            .home_business .business-review-eyebrow {
                font-size: 14px;
            }

            .home_business .business-review-card {
                padding: 18px;
            }

            .home_business .business-review-avatar {
                width: 58px;
                height: 58px;
                flex-basis: 58px;
            }

            .home_business .business-review-author-details h3 {
                max-width: 210px;
                font-size: 17px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (() => {
            const comments = document.querySelectorAll('.home_business .business-review-comment');

            const updateReadMoreButtons = () => {
                comments.forEach((comment) => {
                    const button = comment.parentElement.querySelector('.business-review-toggle');
                    if (!button || button.getAttribute('aria-expanded') === 'true') {
                        return;
                    }

                    button.hidden = comment.scrollHeight <= comment.clientHeight;
                });
            };

            updateReadMoreButtons();
            window.addEventListener('resize', updateReadMoreButtons);

            document.addEventListener('click', (event) => {
                const button = event.target.closest('.home_business .business-review-toggle');
                if (!button) {
                    return;
                }

                const comment = document.getElementById(button.getAttribute('aria-controls'));
                if (!comment) {
                    return;
                }

                const expanded = button.getAttribute('aria-expanded') === 'true';
                comment.classList.toggle('is-expanded', !expanded);
                button.setAttribute('aria-expanded', String(!expanded));
                button.textContent = expanded ? @json(__('Read more')) : @json(__('Read less'));
                updateReadMoreButtons();
            });
        })();
    </script>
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
    @if ($sectionSetting?->services_section)
        @include('frontend.home.partials.services-area')
    @endif
    @if ($sectionSetting?->international_opportunities_section)
        @include('frontend.home.partials.international-opportunities-area')
    @endif
    @if ($sectionSetting?->top_category_section && $trendingCategories->isNotEmpty())
        @include('frontend.home.business.sections.category-area')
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
        <!-- gallery-area -->
        @include('frontend.home.business.sections.gallery-area')
        <!-- gallery-area-end -->
    @endif

    @if ($sectionSetting?->testimonial_section)
        <!-- testimonial-area -->
        @include('frontend.home.business.sections.testimonial-area')
        <!-- testimonial-area-end -->
    @endif

    @if ($sectionSetting?->faq_section && data_get($faqSection?->global_content, 'show_on_homepage', true))
        <!-- faq-area -->
        @include('frontend.home.main.sections.faq-area')
        <!-- faq-area-end -->
    @endif
@endsection
