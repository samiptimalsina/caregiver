@php
    $videoUrl = data_get($faqSection, 'global_content.video_url');
    $image = data_get($faqSection, 'global_content.image');
    $showImage = data_get($faqSection, 'global_content.show_image', true);
    $videoPosterUrl = $showImage && $image ? asset($image) : null;

    if ($showImage && !$videoPosterUrl && ($youtubeVideoId = \Modules\Frontend\app\Models\GalleryItem::youtubeVideoId($videoUrl))) {
        $videoPosterUrl = "https://img.youtube.com/vi/{$youtubeVideoId}/hqdefault.jpg";
    }
@endphp

@if ($videoUrl)
    @include('frontend.components.about-section-video', [
        'videoUrl' => $videoUrl,
        'videoPosterUrl' => $videoPosterUrl,
    ])
@elseif ($showImage && $image)
    <img src="{{ asset($image) }}" alt="{{ __('FAQ section image') }}">
@endif

@if ($videoUrl)
    <style>
        .faq__img.faq__img-video,
        .faq__mask-img.faq__mask-img-video {
            width: 100%;
            height: 100%;
            aspect-ratio: auto;
            overflow: hidden;
            border-radius: 28px;
            background: #000;
            box-shadow: none;
        }

        .faq__img-wrap:has(.faq__img-video),
        .faq__mask-img:has(.about-section-video-shell),
        .faq__area-three .faq__img-four,
        .faq__area-three .faq__img-four .main-img {
            height: 100%;
        }

        .faq__img-video .about-section-video-shell,
        .faq__img-video .about-section-video-preview,
        .faq__mask-img-video .about-section-video-shell,
        .faq__mask-img-video .about-section-video-preview,
        .faq__area-three .main-img .about-section-video-shell,
        .faq__area-three .main-img .about-section-video-preview,
        .faq__img-video .about-section-video-frame,
        .faq__mask-img-video .about-section-video-frame,
        .faq__area-three .main-img .about-section-video-frame,
        .faq__img-video .about-section-video-preview > summary,
        .faq__mask-img-video .about-section-video-preview > summary,
        .faq__area-three .main-img .about-section-video-preview > summary {
            height: 100%;
            aspect-ratio: auto;
        }

        .faq__mask-img.faq__mask-img-video {
            -webkit-mask-image: none;
            mask-image: none;
        }

        .faq__img-video .about-section-video-preview > summary img {
            position: static;
            left: auto;
            bottom: auto;
            transform: none;
        }
    </style>
@endif
