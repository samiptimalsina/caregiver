@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['about_page']['seo_title'])
@section('meta_description', $seo_setting['about_page']['seo_description'])

@section('contents')
    <!-- breadcrumb-area -->
    <x-frontend.breadcrumb :title="__('About Us')" :links="[['url' => route('home'), 'text' => __('Home')], ['url' => '', 'text' => __('about us')]]" />
    <!-- breadcrumb-area-end -->

    <!-- about-area -->
    <section class="about-area tg-motion-effects section-py-120">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-6 col-md-9">
                    <div class="about__images">
                        @if (data_get($aboutSection?->global_content, 'show_image', true))
                            <img src="{{ asset($aboutSection?->global_content?->image) }}" alt="img" class="main-img">
                            <img src="{{ asset('frontend/img/others/about_shape.svg') }}" alt="img"
                                class="shape alltuchtopdown">
                            @if ($aboutSection?->global_content?->video_url)
                                <a href="{{ $aboutSection?->global_content?->video_url }}" class="popup-video" aria-label="Watch introductory video">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="28" viewBox="0 0 22 28"
                                        fill="none">
                                        <path
                                            d="M0.19043 26.3132V1.69421C0.190288 1.40603 0.245303 1.12259 0.350273 0.870694C0.455242 0.6188 0.606687 0.406797 0.79027 0.254768C0.973854 0.10274 1.1835 0.0157243 1.39936 0.00193865C1.61521 -0.011847 1.83014 0.0480663 2.02378 0.176003L20.4856 12.3292C20.6973 12.4694 20.8754 12.6856 20.9999 12.9535C21.1245 13.2214 21.1904 13.5304 21.1904 13.8456C21.1904 14.1608 21.1245 14.4697 20.9999 14.7376C20.8754 15.0055 20.6973 15.2217 20.4856 15.3619L2.02378 27.824C1.83056 27.9517 1.61615 28.0116 1.40076 27.9981C1.18536 27.9847 0.97607 27.8983 0.792638 27.7472C0.609205 27.596 0.457661 27.385 0.352299 27.1342C0.246938 26.8833 0.191236 26.6008 0.19043 26.3132Z"
                                            fill="currentcolor" />
                                    </svg>
                                </a>
                            @endif
                            @use(App\Enums\ThemeList)
                            @php
                                $theme = session()->has('demo_theme') ? session()->get('demo_theme') : DEFAULT_HOMEPAGE;
                            @endphp
                            @if (!in_array($theme, [ThemeList::BUSINESS->value, ThemeList::KINDERGARTEN->value]))
                                <div class="about__enrolled" data-aos="fade-right" data-aos-delay="200">
                                    <p class="title"><span>{{ $hero?->translation_content?->total_student }}</span>
                                        {{ __('Enrolled Students') }}</p>
                                    <img src="{{ asset($hero?->global_content?->enroll_students_image) }}" alt="img">
                                </div>
                            @endif
                        @elseif ($aboutSection?->global_content?->video_url)
                            @include('frontend.components.about-section-video', ['videoUrl' => $aboutSection->global_content->video_url])
                        @endif
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about__content">
                        <div class="section__title">
                            <span class="sub-title">{{ $aboutSection?->translation_content?->short_title ?? __('Get More About Us') }}</span>
                            <h2 class="title">
                                {!! clean(processText($aboutSection?->translation_content?->title)) !!}
                            </h2>
                        </div>

                        {!! clean(processText($aboutSection?->translation_content?->description)) !!}
                        @if ($aboutSection?->global_content?->button_url != null)
                            <div class="tg-button-wrap">
                                <a href="{{ $aboutSection?->global_content?->button_url }}"
                                    class="btn arrow-btn">{{ $aboutSection?->translation_content?->button_text }} <img
                                        src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="img"
                                        class="injectable"></a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-area-end -->

    <!-- mission-vision-area -->
    <section class="about-mission section-py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <div class="section__title text-center mb-50">
                        <span class="sub-title">{{ __('Our Purpose') }}</span>
                        <h2 class="title">{{ __('Mission & Vision') }}</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="about-mission__card">
                        <span class="about-mission__number">01</span>
                        <h3>{{ __('Our Mission') }}</h3>
                        <p>{{ __('Our mission is to empower individuals with comprehensive skills while nurturing them with life-saving techniques, quick response, values, ethics and overall personality development. Through rigorous theoretical classes, practical training and community engagement, we aim to create compassionate, confident and responsible leaders ready to provide excellent service, especially in the healthcare sector.') }}</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-mission__card">
                        <span class="about-mission__number">02</span>
                        <h3>{{ __('Our Vision') }}</h3>
                        <p>{{ __('We envision a future where Nirvan generates enough skilled workers to meet growing local and global job demand. We aspire to build strong candidates dedicated to delivering the highest quality care in hospitals, elderly homes, rehabilitation centres, private companies and beyond, while establishing a trusted name in education and service.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- mission-vision-area-end -->

    <!-- board-message-area -->
    <section class="board-message section-py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="board-message__card">
                        <span class="sub-title">{{ __('Message From Board Directors') }}</span>
                        <h2 class="title">{{ __('A Career Built for Purpose') }}</h2>
                        <p>{{ __('We would like to invite all the youths to Nirvan if they are struggling with finances and building a stable career in Nepal or abroad, and also if they are in search of peace and harmony with their body, mind and soul. As Nirvan, we aim a little higher than just uplifting careers because we believe in working towards holistic wellbeing and long-term contribution to the consciousness of humanity.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- board-message-area-end -->

    <!-- board-directors-area -->
    <section class="about-people section-py-120">
        @php
            $boardDirectors = [
                ['name' => 'Amod Bhatta', 'role' => 'Board Member', 'description' => 'Strategic leader dedicated to advancing healthcare education in Nepal.'],
                ['name' => 'Dr. Himal Bhatta', 'role' => 'Board Member', 'description' => 'Bringing medical expertise and strategic vision to our training programs.'],
                ['name' => 'Dr. Jyoti Sah', 'role' => 'Board Member', 'description' => 'Dedicated to improving healthcare outcomes through quality education and training.'],
                ['name' => 'Rajendra Chataut', 'role' => 'Board Member', 'description' => 'Passionate about building sustainable healthcare training ecosystems in Nepal.'],
            ];
        @endphp
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <div class="section__title text-center mb-50">
                        <span class="sub-title">{{ __('Board of Directors') }}</span>
                        <h2 class="title">{{ __('Our Leadership Team') }}</h2>
                        <p>{{ __('Dedicated professionals guiding our mission to provide exceptional caregiver training and healthcare education.') }}</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                @foreach ($boardDirectors as $index => $director)
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <article class="about-person-card">
                            <span class="about-person-card__number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $director['name'] }}</h3>
                            <span class="designation">{{ __($director['role']) }}</span>
                            <p>{{ __($director['description']) }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- board-directors-area-end -->

    <!-- expert-team-area -->
    <section class="about-team section-py-120">
        @php
            $ourTeam = [
                ['name' => 'RN Bishnu Khadka', 'role' => 'US Registered Nurse | NCLEX Instructor | Caregiver Instructor', 'description' => 'Committed to excellence in caregiver training and healthcare education with years of practical nursing experience.'],
                ['name' => 'RN Bipana Budha Magar', 'role' => 'US Registered Nurse | NCLEX Instructor | Caregiver Instructor', 'description' => 'Dedicated to mentoring future nurses and caregivers through comprehensive, patient-centered education.'],
                ['name' => 'Dr. Jiba Subedi', 'role' => 'Yoga Instructor', 'description' => 'Expert in holistic wellness and therapeutic yoga, integrating mind-body practices for caregiver well-being.'],
                ['name' => 'Mr. Amod Bhatta', 'role' => 'Yoga Instructor', 'description' => 'Passionate about promoting physical and mental health through yoga, with a focus on stress relief and flexibility.'],
            ];
        @endphp
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <div class="section__title text-center mb-50">
                        <span class="sub-title">{{ __('Our Team') }}</span>
                        <h2 class="title">{{ __('Meet Our Expert Instructors') }}</h2>
                        <p>{{ __('Learn from experienced healthcare professionals, certified trainers and industry experts dedicated to preparing you for a successful caregiving career.') }}</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                @foreach ($ourTeam as $member)
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <article class="about-person-card about-team__card">
                            <h3>{{ $member['name'] }}</h3>
                            <span class="designation">{{ __($member['role']) }}</span>
                            <p>{{ __($member['description']) }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- expert-team-area-end -->

    @include('frontend.components.premium-brand-area')


    <section class="faq__area about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="faq__img-wrap tg-svg">
                        <div class="faq__round-text">
                            <div class="curved-circle {{ getSessionLanguage() == 'en' ? '' : 'd-none' }}">
                                * {{ __('Education') }} * {{ __('System ') }} * {{ __('can') }} * {{ __('Make ') }} * {{ __('Change ') }} *
                            </div>
                        </div>
                        <div class="faq__img">
                            <img src="{{ asset($faqSection?->global_content?->image) }}" alt="img">
                            <div class="shape-one">
                                <img src="{{ asset('frontend/img/others/faq_shape01.svg') }}"
                                    class="injectable tg-motion-effects4" alt="img">
                            </div>
                            <div class="shape-two">
                                <span class="svg-icon" id="faq-svg"
                                    data-svg-icon="{{ asset('frontend/img/others/faq_shape02.svg') }}"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="faq__content">
                        <div class="section__title pb-10">
                            <span class="sub-title">{{ $faqSection?->translation_content?->short_title }}</span>
                            <h2 class="title">{!! clean(processText($faqSection?->translation_content?->title)) !!}</h2>
                        </div>
                        <p>{!! clean(processText($faqSection?->translation_content?->description)) !!}</p>
                        <div class="faq__wrap">
                            <div class="accordion" id="accordionExample">
                                @foreach ($faqs as $faq)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button {{ $loop?->first ? '' : 'collapsed' }}"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $faq?->id }}" aria-expanded="true"
                                                aria-controls="collapse{{ $faq?->id }}">
                                                {{ $faq?->translation_question }}
                                            </button>
                                        </h2>
                                        <div id="collapse{{ $faq?->id }}"
                                            class="accordion-collapse collapse {{ $loop?->first ? 'show' : '' }}"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>
                                                    {{ $faq?->translation_answer }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $theme_name = session()->has('demo_theme') ? session()->get('demo_theme') : DEFAULT_HOMEPAGE;
    @endphp

    <!-- features-area -->
    <section class="features__area {{ isRoute('about-us', "feature_{$theme_name}") }}">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="section__title white-title text-center mb-50">
                        <span class="sub-title">{{ __('How We Start Journey') }}</span>
                        <h2 class="title">{{ __('Start your Learning Journey Today!') }}</h2>
                        <p>{{ __('Discover a World of Knowledge and Skills at Your Fingertips – Unlock Your Potential and Achieve Your Dreams with Our Comprehensive Learning Resources!') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="features__item">
                        <div class="features__icon">
                            <img src="{{ asset($ourFeatures?->global_content?->image_one) }}" class="injectable"
                                alt="img">
                        </div>
                        <div class="features__content">
                            <h4 class="title">{{ $ourFeatures?->translation_content?->title_one }}</h4>
                            <p>{{ $ourFeatures?->translation_content?->sub_title_one }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="features__item">
                        <div class="features__icon">
                            <img src="{{ asset($ourFeatures?->global_content?->image_two) }}" class="injectable"
                                alt="img">
                        </div>
                        <div class="features__content">
                            <h4 class="title">{{ $ourFeatures?->translation_content?->title_two }}</h4>
                            <p>{{ $ourFeatures?->translation_content?->sub_title_two }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="features__item">
                        <div class="features__icon">
                            <img src="{{ asset($ourFeatures?->global_content?->image_three) }}" class="injectable"
                                alt="img">
                        </div>
                        <div class="features__content">
                            <h4 class="title">{{ $ourFeatures?->translation_content?->title_three }}</h4>
                            <p>{{ $ourFeatures?->translation_content?->sub_title_three }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="features__item">
                        <div class="features__icon">
                            <img src="{{ asset($ourFeatures?->global_content?->image_four) }}" class="injectable"
                                alt="img">
                        </div>
                        <div class="features__content">
                            <h4 class="title">{{ $ourFeatures?->translation_content?->title_four }}</h4>
                            <p>{{ $ourFeatures?->translation_content?->sub_title_four }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- features-area-end -->

    <!-- testimonial-area -->
    <section class="testimonial__area about_testimonial section-py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="section__title text-center mb-50">
                        <span class="sub-title">{{ __('Our Testimonials') }}</span>
                        <h2 class="title">{{ __('What Students Think and Say About Us') }}</h2>
                        <p>{{ __('genuine feedback from our students about their experiences with our teaching') }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="testimonial__item-wrap">
                        <div class="swiper-container testimonial-swiper-active">
                            <div class="swiper-wrapper">
                                @foreach ($reviews as $testimonial)
                                    <div class="swiper-slide">
                                        <div class="testimonial__item">
                                            <div class="testimonial__item-top">
                                                <div class="testimonial__author">
                                                    <div class="testimonial__author-thumb">
                                                        <img src="{{ asset($testimonial?->image) }}" alt="img">
                                                    </div>
                                                    <div class="testimonial__author-content">
                                                        <div class="rating">
                                                            @for ($i = 0; $i < $testimonial?->rating; $i++)
                                                                <i class="fas fa-star"></i>
                                                            @endfor
                                                        </div>
                                                        <h2 class="title">{{ $testimonial?->translation_name }}</h2>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="testimonial__content">
                                                <p>“ {{ $testimonial?->translation_comment }} ”</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="testimonial__nav">
                            <button class="testimonial-button-prev"><i class="flaticon-arrow-right"></i></button>
                            <button class="testimonial-button-next"><i class="flaticon-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonial-area-end -->


    <!-- newsletter-area -->
    @if ($newsletterSection?->status)
    <section class="newsletter__area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="newsletter__img-wrap">
                        <img src="{{ asset($newsletterSection?->global_content?->image) }}" alt="img">
                        <img src="{{ asset('frontend/img/others/newsletter_shape01.png') }}" alt="img"
                            data-aos="fade-up" data-aos-delay="400">
                        <img src="{{ asset('frontend/img/others/newsletter_shape02.png') }}" alt="img"
                            class="alltuchtopdown">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="newsletter__content">
                        <h2 class="title"><b>{{ __('Want to stay informed about') }}</b> <br>
                            <b>{{ __('new courses and study') }}?</b>
                        </h2>
                        <div class="newsletter__form">
                            <form action="" method="post" class="newsletter">
                                @csrf
                                <input type="email" placeholder="{{ __('Type your email') }}" name="email">
                                <button type="submit" class="btn">{{ __('Subscribe Now') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="newsletter__shape">
            <img src="{{ asset('frontend/img/others/newsletter_shape03.png') }}" alt="img" data-aos="fade-left"
                data-aos-delay="400">
        </div>
    </section>
    @endif
    <!-- newsletter-area-end -->
@push('styles')
<style>
    .about-mission { background: #f7f7fb; }
    .about-mission__card {
        height: 100%;
        position: relative;
        padding: 42px 40px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #ebeaf2;
        box-shadow: 0 16px 40px rgba(24, 25, 28, .06);
    }
    .about-mission__number,
    .about-person-card__number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        margin-bottom: 22px;
        border-radius: 50%;
        background: #6958d6;
        color: #fff;
        font-weight: 700;
    }
    .about-mission__card h3,
    .about-person-card h3 {
        margin-bottom: 12px;
        color: #161439;
        font-size: 24px;
    }
    .board-message {
        background: #161439;
        color: #fff;
    }
    .board-message__card {
        padding: 20px 20px;
        text-align: center;
    }
    .board-message__card .sub-title,
    .board-message__card .title { color: #fff; }
    .board-message__card p {
        max-width: 760px;
        margin: 0 auto;
        color: #e8e7f1;
        font-size: 18px;
        line-height: 1.75;
    }
    .about-people { background: #fff; }
    .about-team { background: #f7f7fb; }
    .about-person-card {
        height: 100%;
        min-height: 250px;
        margin-bottom: 24px;
        padding: 32px 28px;
        border-radius: 10px;
        background: #fff;
        border: 1px solid #ebeaf2;
        text-align: left;
    }
    .about-team__card {
        background: #fff;
        min-height: 235px;
    }
    .about-person-card .designation {
        display: block;
        margin-bottom: 14px;
        color: #6958d6;
        font-weight: 600;
    }
    @media (max-width: 575px) {
        .about-mission__card { padding: 30px 24px; }
        .board-message__card p { font-size: 16px; }
    }
</style>
@endpush
@endsection
