@php
    $videoUrl = trim((string) ($videoUrl ?? ''));
    if (preg_match('~^(?:www\.)?(?:youtube(?:-nocookie)?\.com|youtu\.be|instagram\.com|m\.instagram\.com|tiktok\.com|vm\.tiktok\.com|vt\.tiktok\.com|vimeo\.com)/~i', $videoUrl)) {
        $videoUrl = 'https://' . $videoUrl;
    }

    $videoParts = parse_url($videoUrl) ?: [];
    $videoHost = strtolower($videoParts['host'] ?? '');
    $videoScheme = strtolower($videoParts['scheme'] ?? '');
    $videoPath = $videoParts['path'] ?? '';
    $embedUrl = null;
    $videoFileUrl = null;

    if (in_array($videoScheme, ['http', 'https'], true)) {
        $youtubeHosts = ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com', 'youtu.be', 'www.youtu.be'];
        if (in_array($videoHost, $youtubeHosts, true)) {
            $youtubeVideoId = \Modules\Frontend\app\Models\GalleryItem::youtubeVideoId($videoUrl);
            if (!$youtubeVideoId && preg_match('~^/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})~', $videoPath, $matches)) {
                $youtubeVideoId = $matches[1];
            }
            $embedUrl = $youtubeVideoId ? "https://www.youtube-nocookie.com/embed/{$youtubeVideoId}" : null;
        } elseif (in_array($videoHost, ['tiktok.com', 'www.tiktok.com', 'm.tiktok.com', 'vm.tiktok.com', 'vt.tiktok.com'], true)
            && preg_match('~/(?:@[^/]+/video|video|embed/v2)/(\d+)~', $videoPath, $matches)) {
            $embedUrl = "https://www.tiktok.com/player/v1/{$matches[1]}";
        } elseif (in_array($videoHost, ['instagram.com', 'www.instagram.com', 'm.instagram.com'], true)
            && preg_match('~^/(p|reel|reels|tv)/([A-Za-z0-9_-]+)~', $videoPath, $matches)) {
            $embedUrl = "https://www.instagram.com/{$matches[1]}/{$matches[2]}/embed/";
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
    $hasUnsupportedUrl = $videoUrl !== '' && !$videoFileUrl && !$embedUrl;
@endphp

@if ($embedUrl || $videoFileUrl)
    <div class="about-section-video-frame">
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
@elseif ($hasUnsupportedUrl)
    <div class="about-section-video-unavailable">
        <p>{{ __('This video link cannot be embedded here.') }}</p>
        @if ($hasWebUrl)
            <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer">{{ __('Watch video') }}</a>
        @endif
    </div>
@endif

@if ($embedUrl || $videoFileUrl || $hasUnsupportedUrl)
    <style>
        .about-section-video-frame {
            position: relative;
            width: 100%;
            min-width: 0;
            overflow: hidden;
            aspect-ratio: 16 / 9;
            border: 5px solid #fff;
            border-radius: 20px;
            background: #000;
            box-shadow: 0 18px 45px rgba(28, 27, 73, .18);
        }
        .choose__img-four .about-section-video-frame {
            flex: 1 1 100%;
            border-radius: 30px;
        }
        .about-section-video-frame iframe {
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
        .about-section-video-unavailable {
            display: grid;
            width: 100%;
            aspect-ratio: 16 / 9;
            place-content: center;
            gap: 12px;
            padding: 24px;
            border: 5px solid #fff;
            border-radius: 20px;
            background: #f5f5f5;
            box-shadow: 0 18px 45px rgba(28, 27, 73, .18);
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
            .about-section-video-frame,
            .about-section-video-unavailable {
                border-radius: 14px;
            }
        }
    </style>
@endif
