@php
    $videoUrl = trim((string) ($videoUrl ?? ''));
    $videoParts = parse_url($videoUrl) ?: [];
    $videoHost = strtolower($videoParts['host'] ?? '');
    $videoScheme = strtolower($videoParts['scheme'] ?? '');
    $videoPath = $videoParts['path'] ?? '';
    $embedUrl = null;
    $videoFileUrl = null;
    $isPortraitVideo = false;

    if (in_array($videoScheme, ['http', 'https'], true)) {
        if (in_array($videoHost, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtu.be'], true)) {
            $youtubeVideoId = \Modules\Frontend\app\Models\GalleryItem::youtubeVideoId($videoUrl);
            $embedUrl = $youtubeVideoId ? "https://www.youtube-nocookie.com/embed/{$youtubeVideoId}" : null;
        } elseif (in_array($videoHost, ['tiktok.com', 'www.tiktok.com', 'm.tiktok.com'], true)
            && preg_match('~/(?:@[^/]+/video|embed/v2)/(\d+)~', $videoPath, $matches)) {
            $embedUrl = "https://www.tiktok.com/player/v1/{$matches[1]}";
            $isPortraitVideo = true;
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

    $hasWebUrl = in_array($videoScheme, ['http', 'https'], true) && $videoHost;
@endphp

@if ($embedUrl || $videoFileUrl)
    <div class="about-section-video-frame {{ $isPortraitVideo ? 'about-section-video-frame--portrait' : '' }}">
        @if ($embedUrl)
            <iframe
                src="{{ $embedUrl }}"
                title="{{ __('About section video') }}"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen"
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
@elseif ($hasWebUrl)
    <div class="about-section-video-unavailable">
        <p>{{ __('This video link cannot be embedded here.') }}</p>
        <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer">{{ __('Watch video') }}</a>
    </div>
@endif

@if ($embedUrl || $videoFileUrl || $hasWebUrl)
    <style>
        .about-section-video-frame {
            position: relative;
            width: 100%;
            min-width: 0;
            min-height: 320px;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background: #000;
        }
        .choose__img-four .about-section-video-frame {
            flex: 1 1 100%;
            border-radius: 30px;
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
        .about-section-video-frame--portrait {
            width: min(100%, 360px);
            margin-inline: auto;
            min-height: 480px;
            aspect-ratio: 9 / 16;
        }
        .about-section-video-unavailable {
            display: grid;
            min-height: 320px;
            place-content: center;
            gap: 12px;
            padding: 24px;
            background: #f5f5f5;
            text-align: center;
        }
        .about-section-video-unavailable p {
            margin: 0;
        }
        .about-section-video-unavailable a {
            justify-self: center;
            padding: 10px 20px;
            border-radius: 6px;
            background: #6958d6;
            color: #fff;
        }
        @media (max-width: 575px) {
            .about-section-video-frame {
                min-height: 240px;
            }
            .about-section-video-frame--portrait {
                min-height: 420px;
            }
        }
    </style>
@endif
