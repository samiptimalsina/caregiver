<section class="choose__area-three section-pb-140">
    <div class="container {{ $aboutSection?->global_content?->video_url ? 'about-video-container' : '' }}">
        <div class="row align-items-center justify-content-center {{ $aboutSection?->global_content?->video_url ? 'about-video-layout' : '' }}">
            <div class="col-lg-6 col-md-10 {{ $aboutSection?->global_content?->video_url ? 'about-video-column' : '' }}">
                <div class="choose__img-three">
                    @if ($aboutSection?->global_content?->video_url)
                        @include('frontend.components.about-section-video', ['videoUrl' => $aboutSection->global_content->video_url])
                    @else
                    @if (data_get($aboutSection?->global_content, 'show_image', true))
                        <img src="{{ asset($aboutSection?->global_content?->image) }}" alt="img">
                    @endif
                    @endif
                </div>
            </div>
            <div class="col-lg-6 {{ $aboutSection?->global_content?->video_url ? 'about-content-column' : '' }}">
                <div class="choose__content-three">
                    <div class="section__title mb-15">
                        <span class="sub-title">{{ $aboutSection?->translation_content?->short_title }}</span>
                        <h2 class="title bold">{!! clean(processText($aboutSection?->translation_content?->title)) !!}</h2>
                    </div>
                    <div class=" wsus_content-box">
                        {!! clean(processText($aboutSection?->translation_content?->description)) !!}
                    </div>
                    @if ($aboutSection?->translation_content?->button_text)
                        <a href="{{ $aboutSection?->global_content?->button_url }}"
                            class="btn arrow-btn btn-four">{{ $aboutSection?->translation_content?->button_text }} <img
                                src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt=""
                                class="injectable"></a>
                    @endif

                </div>
            </div>
        </div>
    </div>
</section>