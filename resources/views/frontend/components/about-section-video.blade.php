@php
    $videoUrl = trim((string) ($videoUrl ?? ''));
    $videoParts = parse_url($videoUrl) ?: [];
    $videoHost = strtolower($videoParts['host'] ?? '');
    $videoScheme = strtolower($videoParts['scheme'] ?? '');
    $videoPath = $videoParts['path'] ?? '';
    $embedUrl = null;
    $videoFileUrl = null;

    if (in_array($videoScheme, ['http', 'https'], true)) {
        if (in_array($videoHost, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtu.be'], true)) {
            $youtubeVideoId = \Modules\Frontend\app\Models\GalleryItem::youtubeVideoId($videoUrl);
            $embedUrl = $youtubeVideoId ? "https://www.youtube-nocookie.com/embed/{$youtubeVideoId}" : null;
        } elseif (in_array($videoHost, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)) {
            if ($videoHost === 'player.vimeo.com' && preg_match('~^/video/(\d+)~', $videoPath, $matches)) {
                $embedUrl = "https://player.vimeo.com/video/{$matches[1]}";
            } else {
                $embedUrl = generateVideoEmbedUrl($videoUrl, 'vimeo');
            }
        } elseif (in_array(strtolower(pathinfo($videoPath, PATHINFO_EXTENSION)), ['mp4', 'webm', 'ogg'], true)) {
            $videoFileUrl = $videoUrl;
        }
    } elseif (!$videoScheme && !$videoHost && in_array(strtolower(pathinfo($videoPath, PATHINFO_EXTENSION)), ['mp4', 'webm', 'ogg'], true)) {
        $videoFileUrl = asset($videoUrl);
    }
@endphp

@if ($embedUrl || $videoFileUrl)
    <div class="about-section-video-frame">
        @if ($embedUrl)
            <iframe
                src="{{ $embedUrl }}"
                title="{{ __('About section video') }}"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
        @else
            <video controls playsinline preload="metadata">
                <source src="{{ $videoFileUrl }}">
                {{ __('Your browser does not support the video tag.') }}
            </video>
        @endif
    </div>
    <style>
        .about-section-video-frame {
            position: relative;
            width: 100%;
            min-height: 320px;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background: #000;
        }
        .about-section-video-frame iframe,
        .about-section-video-frame video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            object-fit: cover;
        }
        @media (max-width: 575px) {
            .about-section-video-frame {
                min-height: 240px;
            }
        }
    </style>
@endif
