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
            height: auto;
            aspect-ratio: 1.72;
            overflow: hidden;
            border-radius: 28px;
            background: #000;
            box-shadow: none;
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
