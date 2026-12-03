<section class="about-area tg-motion-effects section-py-120">
    <div class="container {{ $aboutSection?->global_content?->video_url ? 'about-video-container' : '' }}">
        <div class="row align-items-center justify-content-center {{ $aboutSection?->global_content?->video_url ? 'about-video-layout' : '' }}">
            <div class="col-lg-6 col-md-9 {{ $aboutSection?->global_content?->video_url ? 'about-video-column' : '' }}">
                <div class="about__images">
                    @if ($aboutSection?->global_content?->video_url)
                        @include('frontend.components.about-section-video', ['videoUrl' => $aboutSection->global_content->video_url])
                    @else
                    @if (data_get($aboutSection?->global_content, 'show_image', true))
                        <img src="{{ asset($aboutSection?->global_content?->image) }}" alt="img" class="main-img">
                        <img src="{{ asset('frontend/img/others/about_shape.svg') }}" alt="img"
                            class="shape alltuchtopdown">
                        <div class="about__enrolled" data-aos="fade-right" data-aos-delay="200">
                            <p class="title"><span>{{ $hero?->translation_content?->total_student }}</span>
                                {{ __('Enrolled Students') }}</p>
                            <img src="{{ asset($hero?->global_content?->enroll_students_image) }}" alt="img">
                        </div>
                    @endif
                    @endif
                </div>
            </div>
            <div class="col-lg-6 {{ $aboutSection?->global_content?->video_url ? 'about-content-column' : '' }}">
                <div class="about__content">
                    <div class="section__title">
                        <span class="sub-title">{{ $aboutSection?->translation_content?->short_title }}</span>
                        <h2 class="title">
                            {!! clean(processText($aboutSection?->translation_content?->title)) !!}
                        </h2>
                    </div>

                    {!! clean(processText($aboutSection?->translation_content?->description)) !!}

                    <div class="tg-button-wrap">
                        <a href="{{ url($aboutSection?->global_content?->button_url) }}" aria-label="Learn more about us"
                            class="btn arrow-btn">{{ $aboutSection?->translation_content?->button_text }} <img
                                src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="img"
                                class="injectable"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
