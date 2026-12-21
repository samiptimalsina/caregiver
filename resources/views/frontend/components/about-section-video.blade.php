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
    <div class="about-section-video-shell{{ !empty($portraitVideo) ? ' about-section-video-shell--portrait' : '' }}">
        @if ($embedUrl && !empty($videoPosterUrl))
            <details class="about-section-video-preview">
                <summary aria-label="{{ __('Play Nirvan Training Center video') }}">
                    <img src="{{ $videoPosterUrl }}" alt="" loading="lazy">
                </summary>
        @endif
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
        @if ($embedUrl && !empty($videoPosterUrl))
            </details>
        @endif
    </div>
@elseif ($hasUnsupportedUrl)
    <div class="about-section-video-shell">
        <div class="about-section-video-unavailable">
            <p>{{ __('This video link cannot be embedded here.') }}</p>
            @if ($hasWebUrl)
                <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer">{{ __('Watch video') }}</a>
            @endif
        </div>
    </div>
@endif

@if ($embedUrl || $videoFileUrl || $hasUnsupportedUrl)
    <style>
        .about-section-video-shell {
            position: relative;
            z-index: 0;
            width: 100%;
        }
        .about-video-container {
            width: calc(100% - 48px);
            max-width: 1600px;
        }
        .about-video-layout > .about-video-column {
            flex: 0 0 56.5%;
            max-width: 56.5%;
        }
        .about-video-layout > .about-content-column {
            flex: 0 0 43.5%;
            max-width: 43.5%;
            padding-left: 24px;
        }
        .about-video-layout > .about-video-column {
            padding-right: 10px;
            padding-left: 18px;
        }
        .about-video-layout .about__content,
        .about-video-layout .about__content-four,
        .about-video-layout .about__content-five,
        .about-video-layout .about__content-six,
        .about-video-layout .choose__content-two,
        .about-video-layout .choose__content-three,
        .about-video-layout .choose__content-four {
            max-width: 570px;
        }
        .about-video-layout .about__images,
        .about-video-layout .about__images-four,
        .about-video-layout .about__images-five,
        .about-video-layout .about__images-six,
        .about-video-layout .choose__img-two,
        .about-video-layout .choose__img-three,
        .about-video-layout .choose__img-four {
            width: 100%;
            margin: 0;
        }
        .about-video-layout .about__images {
            margin-left: 0;
            margin-right: 0;
        }
        .choose__img-four .about-section-video-shell {
            flex: 1 1 100%;
        }
        .about-video-layout .about-section-video-shell::before,
        .about-video-layout .about-section-video-shell::after {
            position: absolute;
            z-index: -1;
            content: "";
            pointer-events: none;
        }
        .about-video-layout .about-section-video-shell::before {
            top: -42px;
            left: -42px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: #e8e7ff;
            opacity: .8;
        }
        .about-video-layout .about-section-video-shell::after {
            top: -70px;
            left: -10px;
            width: 100px;
            height: 75px;
            background-image: radial-gradient(#c9c5ff 2px, transparent 2px);
            background-size: 18px 18px;
        }
        .about-video-layout .about-section-video-shell {
            width: 100%;
        }
        .about-section-video-frame {
            position: relative;
            width: 100%;
            min-width: 0;
            overflow: hidden;
            aspect-ratio: 1.72;
            border: 6px solid #fff;
            border-radius: 28px;
            background: #000;
            box-shadow: 0 22px 48px rgba(35, 33, 84, .2);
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
        .about-section-video-preview {
            width: 100%;
        }
        .about-section-video-preview > summary {
            display: block;
            width: 100%;
            overflow: hidden;
            aspect-ratio: 1.72;
            border: 6px solid #fff;
            border-radius: 28px;
            background: #000;
            box-shadow: 0 22px 48px rgba(35, 33, 84, .2);
            cursor: pointer;
            list-style: none;
        }
        .about-section-video-preview > summary::-webkit-details-marker {
            display: none;
        }
        .about-section-video-preview > summary img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .about-section-video-preview[open] > summary {
            display: none;
        }
        .about-section-video-preview > summary:focus-visible {
            outline: 3px solid #6958d6;
            outline-offset: 4px;
        }
        .about-section-video-unavailable {
            display: grid;
            width: 100%;
            aspect-ratio: 1.72;
            place-content: center;
            gap: 12px;
            padding: 24px;
            border: 6px solid #fff;
            border-radius: 28px;
            background: #f5f5f5;
            box-shadow: 0 22px 48px rgba(35, 33, 84, .2);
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
        @media (max-width: 991.98px) {
            .about-video-layout .about-section-video-shell::before {
                width: 160px;
                height: 160px;
                top: -24px;
                left: -12px;
            }
            .about-video-layout .about-section-video-shell::after {
                top: -40px;
                left: 0;
            }
        }
        @media (max-width: 575px) {
            .about-section-video-frame,
            .about-section-video-unavailable,
            .about-section-video-preview > summary {
                border-radius: 16px;
            }
            .about-video-layout .about-section-video-shell::before {
                width: 130px;
                height: 130px;
                top: -20px;
                left: -10px;
            }
            .about-video-layout .about-section-video-shell::after {
                display: none;
            }
        }
        @media (max-width: 991.98px) {
            .about-video-layout > .about-video-column,
            .about-video-layout > .about-content-column {
                flex: 0 0 100%;
                max-width: 100%;
                padding-right: 12px;
                padding-left: 12px;
            }
            .about-video-layout .about-content-column {
                margin-top: 40px;
            }
        }
    </style>
@endif
