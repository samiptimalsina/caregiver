@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['home_page']['seo_title'])
@section('meta_description', $seo_setting['home_page']['seo_description'])
@section('meta_keywords', '')

@push('styles')
    <style>
        .home_main .home-gallery-section {
            padding: 70px 0;
        }

        .home_main .home-gallery-heading {
            margin-bottom: 35px;
        }

        .home_main .home-gallery-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .home_main .home-gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .home_main .home-gallery-item {
            position: relative;
            display: block;
            min-height: 220px;
            overflow: hidden;
            border-radius: 18px;
            background: #f2f2f2;
        }

        .home_main .home-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .home_main .home-gallery-caption {
            position: absolute;
            right: 12px;
            bottom: 12px;
            left: 12px;
            padding: 8px 12px;
            border-radius: 8px;
            background: rgba(18, 18, 18, .72);
            color: #fff;
        }

        @media (max-width: 767.98px) {
            .home_main .home-gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .home_main .home-gallery-item {
                min-height: 160px;
            }
        }

        @media (max-width: 575.98px) {
            .home_main .home-gallery-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (() => {
            const comments = document.querySelectorAll('.home_main .business-review-comment');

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
                const button = event.target.closest('.home_main .business-review-toggle');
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
            });
        })();
    </script>
@endpush

@section('contents')
    @if ($sectionSetting?->hero_section)
        <!-- banner-area -->
        @include('frontend.home.main.sections.banner-area')
        <!-- banner-area-end -->
    @endif

    @if ($sectionSetting?->brands_section)
        <!-- brand-area -->
        @include('frontend.home.main.sections.brand-area')
        <!-- brand-area-end -->
    @endif

    @if ($sectionSetting?->about_section)
        <!-- why-choose-us-area -->
        @include('frontend.home.main.sections.about-area')
        <!-- why-choose-us-area-end -->
    @endif

    @if ($sectionSetting?->featured_course_section)
        <!-- course-area -->
        @include('frontend.home.main.sections.course-area')
        <!-- course-area-end -->
    @endif

    @if ($sectionSetting?->services_section)
        @include('frontend.home.partials.services-area')
    @endif

    @if ($sectionSetting?->international_opportunities_section)
        @include('frontend.home.partials.international-opportunities-area')
    @endif

    @if ($homeGalleryItems->isNotEmpty())
        @include('frontend.home.business.sections.gallery-area')
    @endif

    @if ($sectionSetting?->testimonial_section)
        @include('frontend.home.business.sections.testimonial-area')
    @endif

    @if ($sectionSetting?->faq_section && data_get($faqSection?->global_content, 'show_on_homepage', true))
        <!-- faq-area -->
        @include('frontend.home.main.sections.faq-area')
        <!-- faq-area-end -->
    @endif

    @if ($sectionSetting?->featured_instructor_section && $featuredInstructorSection?->show_on_homepage)
        <!-- instructor-area -->
        @include('frontend.home.main.sections.instructor-area')
        <!-- instructor-area-end -->
    @endif

    @if ($sectionSetting?->latest_blog_section)
        <!-- blog-area -->
        @include('frontend.home.main.sections.blog-area')
        <!-- blog-area-end -->
    @endif
@endsection
