<section class="choose__area-four tg-motion-effects section-py-140 business-why-choose-area">
    <div class="container {{ $aboutSection?->global_content?->video_url ? 'about-video-container' : '' }}">
        <div class="row align-items-center justify-content-center {{ $aboutSection?->global_content?->video_url ? 'about-video-layout' : '' }}">
            <div class="col-lg-6 col-md-10 {{ $aboutSection?->global_content?->video_url ? 'about-video-column' : '' }}">
                <div class="choose__img-four">
                    @if ($aboutSection?->global_content?->video_url)
                        @php
                            $aboutVideoUrl = trim((string) $aboutSection->global_content->video_url);
                            if (preg_match('~^(?:www\.)?(?:youtube(?:-nocookie)?\.com|youtu\.be)/~i', $aboutVideoUrl)) {
                                $aboutVideoUrl = 'https://' . $aboutVideoUrl;
                            }
                            $aboutVideoId = \Modules\Frontend\app\Models\GalleryItem::youtubeVideoId($aboutVideoUrl);
                        @endphp
                        @include('frontend.components.about-section-video', [
                            'videoUrl' => $aboutVideoUrl,
                            'videoPosterUrl' => $aboutVideoId
                                ? "https://img.youtube.com/vi/{$aboutVideoId}/hqdefault.jpg"
                                : null,
                        ])
                    @else
                    @if (data_get($aboutSection?->global_content, 'show_image', true))
                        <div class="left__side">
                            <img src="{{ asset($aboutSection?->global_content?->image) }}" alt="img" data-aos="fade-down" data-aos-delay="200">
                            <img src="{{ asset($aboutSection?->global_content?->image_two) }}" alt="img" data-aos="fade-up" data-aos-delay="200">
                        </div>
                        <div class="right__side" data-aos="fade-left" data-aos-delay="400">
                            <img src="{{ asset($aboutSection?->global_content?->image_three) }}" alt="img">
                        </div>
                        <img src="{{ asset('frontend/img/others/h7_choose_shape01.svg') }}" alt="shape" class="shape shape-one tg-motion-effects4">
                        <img src="{{ asset('frontend/img/others/h7_choose_shape02.svg') }}" alt="shape" class="shape shape-two alltuchtopdown">
                        <img src="{{ asset('frontend/img/others/h7_choose_shape03.svg') }}" alt="shape" class="shape shape-three tg-motion-effects7">
                    @endif
                    @endif
                </div>
            </div>
            <div class="col-lg-6 {{ $aboutSection?->global_content?->video_url ? 'about-content-column' : '' }}">
                <div class="">
                    <div class="section__title ">
                        <span class="sub-title">{{ $aboutSection?->translation_content?->short_title }}</span>
                        <h2 class="title bold">{!! clean(processText($aboutSection?->translation_content?->title)) !!}</h2>
                    </div>
                    {!! clean(processText($aboutSection?->translation_content?->description)) !!}
                    <a href="{{ $aboutSection?->global_content?->button_url }}" class="btn arrow-btn btn-four mt-20">{{ $aboutSection?->translation_content?->button_text }} <img src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="" class="injectable"></a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .business-why-choose-area {
        padding: 80px 0 56px;
    }

    @media (max-width: 767.98px) {
        .business-why-choose-area {
            padding: 64px 0 40px;
        }
    }
</style>