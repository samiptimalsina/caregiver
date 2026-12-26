@php
    $videoUrl = data_get($faqSection, 'global_content.video_url');
    $image = data_get($faqSection, 'global_content.image');
    $showImage = data_get($faqSection, 'global_content.show_image', true);
    $videoPosterUrl = $showImage && $image ? asset($image) : null;
    $isPortraitVideoUrl = preg_match('~(?:youtube(?:-nocookie)?\.com/shorts/|tiktok\.com/|instagram\.com/(?:reel|reels)/)~i', $videoUrl ?? '') === 1;

    if ($showImage && !$videoPosterUrl && ($youtubeVideoId = \Modules\Frontend\app\Models\GalleryItem::youtubeVideoId($videoUrl))) {
        $videoPosterUrl = "https://img.youtube.com/vi/{$youtubeVideoId}/hqdefault.jpg";
    }
@endphp

@if ($videoUrl)
    @include('frontend.components.about-section-video', [
        'videoUrl' => $videoUrl,
        'videoPosterUrl' => $videoPosterUrl,
        'portraitVideo' => $isPortraitVideoUrl,
    ])
@elseif ($showImage && $image)
    <img src="{{ asset($image) }}" alt="{{ __('FAQ section image') }}">
@endif

@if ($videoUrl)
    <style>
        .faq__img.faq__img-video {
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 28px;
            background: #000;
            box-shadow: none;
        }

        .faq__img-wrap:has(.faq__img-video),
        .faq__mask-img:has(.about-section-video-shell) {
            height: auto;
        }

        .faq__img-video .about-section-video-shell,
        .faq__img-video .about-section-video-preview,
        .faq__mask-img-video .about-section-video-shell,
        .faq__mask-img-video .about-section-video-preview {
            height: auto;
            aspect-ratio: 16 / 9;
        }

        .faq__img-video .about-section-video-frame,
        .faq__mask-img-video .about-section-video-frame,
        .faq__img-video .about-section-video-preview > summary,
        .faq__mask-img-video .about-section-video-preview > summary {
            height: auto;
            aspect-ratio: 16 / 9;
        }

        .faq__mask-img.faq__mask-img-video {
            height: auto;
            aspect-ratio: 16 / 9;
            -webkit-mask-image: none;
            mask-image: none;
        }

        .faq__img-video .about-section-video-preview > summary img {
            position: static;
            left: auto;
            bottom: auto;
            transform: none;
            object-fit: cover;
            object-position: center;
        }

        .faq__mask-img-video .about-section-video-preview > summary img,
        .faq__mask-img-video .about-section-video-frame iframe,
        .faq__mask-img-video .about-section-video-frame video {
            object-fit: cover;
            object-position: center;
        }

        .faq__area-three .faq__img-four .main-img .about-section-video-shell,
        .faq__area-three .faq__img-four .main-img .about-section-video-preview {
            width: 100%;
            height: auto;
            min-width: 0;
        }

        .faq__area-three .faq__img-four .main-img .about-section-video-frame,
        .faq__area-three .faq__img-four .main-img .about-section-video-preview > summary {
            width: 100%;
            height: auto;
            aspect-ratio: 1.72;
        }

        .faq__area-three .faq__img-four .main-img .about-section-video-preview > summary img,
        .faq__area-three .faq__img-four .main-img .about-section-video-frame iframe,
        .faq__area-three .faq__img-four .main-img .about-section-video-frame video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .faq__img-video:has(.about-section-video-shell--portrait),
        .faq__img-video:has(.about-section-video-frame--portrait),
        .faq__mask-img-video:has(.about-section-video-shell--portrait),
        .faq__mask-img-video:has(.about-section-video-frame--portrait) {
            aspect-ratio: 9 / 16;
        }

        .faq__img-video .about-section-video-shell--portrait,
        .faq__mask-img-video .about-section-video-shell--portrait,
        .faq__img-video .about-section-video-shell:has(.about-section-video-frame--portrait),
        .faq__mask-img-video .about-section-video-shell:has(.about-section-video-frame--portrait),
        .faq__img-video .about-section-video-preview:has(.about-section-video-frame--portrait),
        .faq__mask-img-video .about-section-video-preview:has(.about-section-video-frame--portrait) {
            height: auto;
            aspect-ratio: 9 / 16;
        }

        .faq__img-video .about-section-video-shell--portrait .about-section-video-frame,
        .faq__img-video .about-section-video-shell--portrait .about-section-video-preview > summary,
        .faq__mask-img-video .about-section-video-shell--portrait .about-section-video-frame,
        .faq__mask-img-video .about-section-video-shell--portrait .about-section-video-preview > summary,
        .faq__img-video .about-section-video-shell:has(.about-section-video-frame--portrait) .about-section-video-frame,
        .faq__mask-img-video .about-section-video-shell:has(.about-section-video-frame--portrait) .about-section-video-frame,
        .faq__img-video .about-section-video-frame--portrait,
        .faq__mask-img-video .about-section-video-frame--portrait {
            height: auto;
            aspect-ratio: 9 / 16;
        }

        /* Columns stack below lg, so "height: 100%" has nothing to fill:
           give the video its own 16:9 box instead of collapsing. */
        @media (max-width: 991.98px) {
            .faq__img-wrap:has(.faq__img-video) {
                height: auto;
                max-width: none;
                margin-bottom: 40px;
            }

            .faq__img.faq__img-video {
                height: auto;
                max-width: none;
                aspect-ratio: 16 / 9;
            }

            .faq__img.faq__img-video:has(.about-section-video-shell--portrait),
            .faq__img.faq__img-video:has(.about-section-video-frame--portrait) {
                width: min(100%, calc(65svh * 9 / 16));
                margin-inline: auto;
                aspect-ratio: 9 / 16;
            }
        }

        @media (max-width: 575.98px) {
            .faq__img.faq__img-video {
                border-radius: 20px;
            }
        }

        @media (max-width: 767.98px) {
            .faq__mask-img.faq__mask-img-video {
                width: 100%;
                height: auto;
                aspect-ratio: 16 / 9;
            }

            .faq__mask-img.faq__mask-img-video:has(.about-section-video-shell--portrait),
            .faq__mask-img.faq__mask-img-video:has(.about-section-video-frame--portrait) {
                width: min(100%, calc(65svh * 9 / 16));
                margin-inline: auto;
                aspect-ratio: 9 / 16;
            }
        }
    </style>

    <script>
        document.querySelectorAll('.faq__img-video video, .faq__mask-img-video video').forEach((video) => {
            const updateVideoOrientation = () => {
                video.closest('.about-section-video-frame')?.classList.toggle(
                    'about-section-video-frame--portrait',
                    video.videoHeight > video.videoWidth
                );
            };

            if (video.readyState >= 1) {
                updateVideoOrientation();
            } else {
                video.addEventListener('loadedmetadata', updateVideoOrientation, { once: true });
            }
        });
    </script>
@endif
