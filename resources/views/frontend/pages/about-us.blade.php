@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['about_page']['seo_title'])
@section('meta_description', $seo_setting['about_page']['seo_description'])

@section('contents')
    <!-- breadcrumb-area -->
    <x-frontend.breadcrumb :title="__('About Us')" :links="[['url' => route('home'), 'text' => __('Home')], ['url' => '', 'text' => __('about us')]]" />
    <!-- breadcrumb-area-end -->

    <!-- about-area -->
    <section class="about-area about-us-intro tg-motion-effects section-py-120">
        <div class="container {{ $aboutSection?->global_content?->video_url ? 'about-video-container' : '' }}">
            <div class="row align-items-center justify-content-center {{ $aboutSection?->global_content?->video_url ? 'about-video-layout about-us-video-layout' : '' }}">
                <div class="col-lg-6 col-md-9 {{ $aboutSection?->global_content?->video_url ? 'about-video-column' : '' }}">
                    <div class="about__images">
                        @if ($aboutSection?->global_content?->video_url)
                            @include('frontend.components.about-section-video', [
                                'videoUrl' => $aboutSection->global_content->video_url,
                                'videoPosterUrl' => $aboutSection->global_content->image
                                    ? asset($aboutSection->global_content->image)
                                    : null,
                            ])
                        @else
                            @if (data_get($aboutSection?->global_content, 'show_image', true))
                                <img src="{{ asset($aboutSection?->global_content?->image) }}" alt="img" class="main-img">
                                <img src="{{ asset('frontend/img/others/about_shape.svg') }}" alt="img"
                                    class="shape alltuchtopdown">
                                @php
                                    $theme = session()->has('demo_theme') ? session()->get('demo_theme') : DEFAULT_HOMEPAGE;
                                @endphp
                                @if (!in_array($theme, [\App\Enums\ThemeList::BUSINESS->value, \App\Enums\ThemeList::KINDERGARTEN->value]))
                                    <div class="about__enrolled" data-aos="fade-right" data-aos-delay="200">
                                        <p class="title"><span>{{ $hero?->translation_content?->total_student }}</span>
                                            {{ __('Enrolled Students') }}</p>
                                        <img src="{{ asset($hero?->global_content?->enroll_students_image) }}" alt="img">
                                    </div>
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
                <div class="col-lg-6 {{ $aboutSection?->global_content?->video_url ? 'about-content-column' : '' }}">
                    <div class="about__content">
                        <div class="section__title">
                            <span class="sub-title">{{ $aboutSection?->translation_content?->short_title ?? __('Get More About Us') }}</span>
                            <h2 class="title">
                                {!! clean(processText($aboutSection?->translation_content?->title)) !!}
                            </h2>
                        </div>

                        {!! clean(processText($aboutSection?->translation_content?->description)) !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-area-end -->

    @if ($aboutSection?->global_content?->video_url)
        <style>
            .about-us-video-layout .about__content {
                width: 100%;
                max-width: none;
            }

        </style>
    @endif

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
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <div class="section__title text-center mb-50">
                        <span class="sub-title">{{ __('Our Board') }}</span>
                        <h2 class="title">{{ __('Board') }} <span>{{ __('Members') }}</span></h2>
                        <p>{{ __('Our dedicated board members bring vision, leadership and expertise.') }}</p>
                        <span class="about-people__title-rule" aria-hidden="true"></span>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center about-people__grid">
                @foreach ($boardDirectors as $index => $director)
                    <div class="col-xl-3 col-lg-6 col-md-6 about-people__item">
                        <article class="about-person-card about-people__card" tabindex="0">
                            <span class="about-person-card__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <img class="about-person-card__photo"
                                src="{{ asset(data_get($director, 'image') ?: 'uploads/website-images/default-avatar.png') }}"
                                alt="{{ data_get($director, 'name') }}">
                            <div class="about-person-card__content">
                                <h3>{{ data_get($director, 'name') }}</h3>
                                <span class="designation">{{ __(data_get($director, 'role')) }}</span>
                                <p>{{ __(data_get($director, 'description')) }}</p>
                            </div>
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

    @if ($featuredInstructorSection?->show_on_about_page)
        @include("frontend.home.{$theme_name}.sections.instructor-area")
    @endif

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

    @if ($sectionSetting?->our_features_section)
    <!-- features-area -->
    <section class="features__area about-journey {{ isRoute('about-us', "feature_{$theme_name}") }}">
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
    @endif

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
    .about-us-intro {
        padding: clamp(48px, 6vw, 80px) 0;
    }

    .about-us-intro .section__title .sub-title,
    .about-mission .section__title .sub-title,
    .about-people .section__title .sub-title,
    .about-team .section__title .sub-title,
    .about-journey .section__title .sub-title {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        background: #eeedff;
        color: #5e51d9;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.3;
    }

    .about-us-intro .section__title .title,
    .about-mission .section__title .title,
    .about-people .section__title .title,
    .about-team .section__title .title,
    .about-journey .section__title .title {
        color: #171744;
        font-size: clamp(28px, 3.2vw, 42px);
        line-height: 1.18;
    }

    .about-us-intro .about__content > p {
        color: #5d627b;
        font-size: 16px;
        line-height: 1.75;
    }

    .about-mission {
        padding: 72px 0;
        background: linear-gradient(135deg, #f3f2ff 0%, #fbfbff 52%, #eeedff 100%);
    }

    .about-mission .section__title {
        margin-bottom: 36px;
    }

    .about-mission__card {
        height: 100%;
        position: relative;
        padding: 32px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid rgba(105, 88, 214, .12);
        box-shadow: 0 14px 36px rgba(39, 38, 104, .08);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .about-mission__card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 42px rgba(39, 38, 104, .13);
    }

    .about-mission__number,
    .about-person-card__number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        margin-bottom: 18px;
        border-radius: 50%;
        background: linear-gradient(135deg, #7465ff, #4d43d2);
        color: #fff;
        font-weight: 700;
        box-shadow: 0 6px 16px rgba(91, 77, 220, .24);
    }

    .about-mission__card h3,
    .about-person-card h3 {
        margin-bottom: 10px;
        color: #171744;
        font-size: 20px;
        font-weight: 700;
    }

    .about-mission__card p {
        margin: 0;
        color: #62677f;
        line-height: 1.7;
    }

    .board-message {
        position: relative;
        overflow: hidden;
        padding: 72px 0;
        background:
            radial-gradient(ellipse at 10% 110%, rgba(105, 88, 214, .48), transparent 42%),
            radial-gradient(ellipse at 92% -20%, rgba(90, 81, 225, .35), transparent 38%),
            linear-gradient(115deg, #151344, #25206c 54%, #11123e);
        color: #fff;
    }

    .board-message__card {
        padding: 12px 20px;
        text-align: center;
    }

    .board-message__card .sub-title,
    .board-message__card .title {
        color: #fff;
    }

    .board-message__card .sub-title {
        display: inline-block;
        margin-bottom: 12px;
        padding: 6px 14px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .1);
        color: #dcd9ff;
        font-size: 13px;
        font-weight: 700;
    }

    .board-message__card .title {
        margin-bottom: 14px;
        font-size: clamp(28px, 3vw, 38px);
    }

    .board-message__card p {
        max-width: 760px;
        margin: 0 auto;
        color: #e4e3fa;
        font-size: 17px;
        line-height: 1.8;
    }

    .about-people,
    .about-team {
        padding: 76px 0;
    }

    .about-people {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(ellipse at -5% -5%, rgba(71, 145, 255, .1), transparent 28%),
            radial-gradient(ellipse at 105% 110%, rgba(71, 145, 255, .1), transparent 32%),
            linear-gradient(180deg, #f8fbff 0%, #f0f6ff 100%);
    }

    .about-people .section__title .sub-title {
        position: relative;
        display: block;
        width: max-content;
        margin: 0 auto 8px;
        padding: 10px 38px;
        border-radius: 999px;
        background: #1767ef;
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: .16em;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .about-people .section__title .sub-title::before,
    .about-people .section__title .sub-title::after {
        position: absolute;
        top: 50%;
        width: clamp(35px, 10vw, 196px);
        height: 1px;
        background: #8db5ff;
        content: "";
    }

    .about-people .section__title .sub-title::before {
        right: calc(100% + 24px);
    }

    .about-people .section__title .sub-title::after {
        left: calc(100% + 24px);
    }

    .about-people .section__title .title {
        margin-bottom: 4px;
        color: #112748;
        font-size: clamp(36px, 4vw, 54px);
        font-weight: 700;
        letter-spacing: -.035em;
        line-height: 1.08;
    }

    .about-people .section__title .title span {
        color: #1767ef;
    }

    .about-people .section__title p {
        max-width: 680px;
        margin: 6px auto 0;
        color: #475b7d;
        font-size: clamp(16px, 1.5vw, 20px);
        line-height: 1.5;
    }

    .about-people__title-rule {
        display: block;
        width: 82px;
        height: 5px;
        margin: 14px auto 0;
        border-radius: 999px;
        background: #1767ef;
    }

    .about-team {
        background: linear-gradient(135deg, #f5f4ff 0%, #fff 52%, #f0efff 100%);
    }

    .about-people .section__title,
    .about-team .section__title {
        margin-bottom: 34px;
    }

    .about-team .section__title p {
        max-width: 680px;
        margin: 12px auto 0;
        color: #666b83;
        line-height: 1.7;
    }

    .about-people__grid {
        display: flex;
        flex-wrap: nowrap;
        gap: 20px;
        margin: 0;
    }

    .about-people__item {
        min-width: 0;
        padding: 0;
        flex: 1 1 0;
        max-width: none;
        transition: flex-grow .45s ease;
    }

    .about-people__item:hover,
    .about-people__item:focus-within {
        flex-grow: 1.4;
    }

    .about-people__card {
        position: relative;
        isolation: isolate;
        height: clamp(340px, 25vw, 450px);
        min-height: 340px;
        margin-bottom: 0;
        padding: 0;
        overflow: hidden;
        border: 2px solid rgba(255, 255, 255, .95);
        border-radius: 26px;
        background: #e8edf2;
        box-shadow: 0 10px 28px rgba(39, 38, 104, .12);
        text-align: left;
        transition: border-color .4s ease, box-shadow .4s ease, transform .4s ease;
    }

    .about-people__card::after {
        position: absolute;
        z-index: 1;
        inset: 0;
        background:
            radial-gradient(ellipse at 100% 100%, rgba(34, 128, 255, .32), transparent 38%),
            linear-gradient(180deg, transparent 24%, rgba(255, 255, 255, .5) 52%, rgba(248, 251, 255, .98) 100%);
        content: "";
        opacity: 0;
        transition: opacity .4s ease;
    }

    .about-people__card:hover,
    .about-people__card:focus-visible {
        transform: translateY(-4px);
        border-color: #1767ef;
        box-shadow: 0 18px 38px rgba(23, 103, 239, .25);
    }

    .about-people__card:hover::after,
    .about-people__card:focus-visible::after {
        opacity: 1;
    }

    .about-people__card:focus-visible {
        outline: 3px solid #6958d6;
        outline-offset: 4px;
    }

    .about-people__card .about-person-card__photo {
        position: absolute;
        z-index: 0;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        margin: 0;
        border: 0;
        border-radius: inherit;
        object-fit: cover;
        transition: transform .7s cubic-bezier(.2, .7, .2, 1);
    }

    .about-people__card:hover .about-person-card__photo,
    .about-people__card:focus-visible .about-person-card__photo {
        transform: scale(1.06);
    }

    .about-people__card .about-person-card__number {
        position: absolute;
        z-index: 2;
        top: 35%;
        left: 24px;
        display: grid;
        min-width: 58px;
        min-height: 56px;
        margin: 0;
        padding: 8px 10px;
        border-radius: 13px;
        background: #1767ef;
        box-shadow: 0 8px 18px rgba(23, 103, 239, .25);
        color: #fff;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.1;
        opacity: 0;
        transform: translateY(10px);
        transition: opacity .35s ease, transform .35s ease;
    }

    .about-person-card__content {
        position: absolute;
        z-index: 2;
        right: 24px;
        bottom: 22px;
        left: 28px;
        opacity: 0;
        transform: translateY(16px);
        transition: opacity .4s ease, transform .4s ease;
    }

    .about-people__card:hover .about-person-card__number,
    .about-people__card:focus-visible .about-person-card__number,
    .about-people__card:hover .about-person-card__content,
    .about-people__card:focus-visible .about-person-card__content {
        opacity: 1;
        transform: translateY(0);
    }

    .about-people__card h3 {
        margin-bottom: 7px;
        color: #10254a;
        font-size: clamp(22px, 2vw, 30px);
        font-weight: 700;
        line-height: 1.2;
    }

    .about-people__card .designation {
        margin-bottom: 10px;
        color: #1767ef;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .about-people__card p {
        max-width: 290px;
        color: #3e5272;
        font-size: 16px;
        line-height: 1.55;
    }

    @media (max-width: 991px) {
        .about-people__grid {
            flex-wrap: wrap;
        }

        .about-people__item {
            flex: 1 1 calc(50% - 10px);
        }
    }

    @media (max-width: 575px) {
        .about-people__item {
            flex-basis: 100%;
        }

        .about-people__card .about-person-card__content {
            right: 20px;
            bottom: 20px;
            left: 20px;
        }

        .about-people__card .about-person-card__number {
            left: 20px;
        }
    }

    @media (hover: none) {
        .about-people__card::after,
        .about-people__card .about-person-card__number,
        .about-people__card .about-person-card__content {
            opacity: 1;
        }

        .about-people__card .about-person-card__number,
        .about-people__card .about-person-card__content {
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .about-people__item,
        .about-people__card,
        .about-people__card::after,
        .about-people__card .about-person-card__photo,
        .about-people__card .about-person-card__number,
        .about-people__card .about-person-card__content {
            transition: none;
        }
    }

    /* Instructor cards retain their static layout. */
    .about-team__card {
        height: 100%;
        min-height: 0;
        margin-bottom: 24px;
        padding: 26px 22px;
        border: 1px solid rgba(105, 88, 214, .13);
        border-radius: 18px;
        background: linear-gradient(145deg, #fff, #fafaff);
        box-shadow: 0 10px 28px rgba(39, 38, 104, .07);
    }

    .about-team__card {
        min-height: 230px;
        text-align: left;
    }

    .about-team__card .designation {
        display: block;
        margin-bottom: 10px;
        color: #6958d6;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.5;
    }

    .about-team__card p {
        margin: 0;
        color: #6a6f86;
        font-size: 14px;
        line-height: 1.65;
    }

    .about-journey {
        position: relative;
        overflow: hidden;
        padding: 72px 0;
        background:
            radial-gradient(ellipse at 0 100%, rgba(105, 88, 214, .42), transparent 40%),
            linear-gradient(115deg, #17154c, #292578 54%, #121340);
    }

    .about-journey .section__title .sub-title {
        background: rgba(255, 255, 255, .12);
        color: #e0ddff;
    }

    .about-journey .section__title .title,
    .about-journey .section__title p {
        color: #fff;
    }

    .about-journey .features__item {
        height: 100%;
        padding: 26px 22px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 16px;
        background: rgba(255, 255, 255, .08);
        box-shadow: 0 10px 26px rgba(8, 8, 42, .16);
    }

    .about-journey .features__content .title,
    .about-journey .features__content p {
        color: #fff;
    }

    .about_testimonial {
        padding: 76px 0;
        background: #f8f8ff;
    }

    .about_testimonial .testimonial__item {
        border: 1px solid rgba(105, 88, 214, .1);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 32px rgba(39, 38, 104, .07);
    }

    @media (max-width: 575px) {
        .about-mission,
        .board-message,
        .about-people,
        .about-team,
        .about-journey,
        .about_testimonial {
            padding: 52px 0;
        }

        .about-mission__card {
            padding: 26px 22px;
        }

        .board-message__card {
            padding: 0;
        }

        .board-message__card p {
            font-size: 15px;
        }

        .about-team__card {
            min-height: 0;
        }

        .about-journey .features__item {
            margin-bottom: 16px;
        }
    }
</style>
@endpush
@endsection
