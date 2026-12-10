@extends('frontend.layouts.master')

@section('meta_title', __('Video & Image Gallery'))
@section('meta_description', __('Explore our latest videos and photos showcasing our work, services, and achievements.'))

@section('contents')
    <section class="media-gallery-page">
        <div class="media-gallery-hero">
            <div class="media-gallery-hero-glow" aria-hidden="true"></div>
            <div class="container media-gallery-hero-inner">
                <div class="media-gallery-hero-copy">
                    <div class="media-gallery-eyebrow"><span></span>{{ __('Our moments, in focus') }}</div>
                    <h1>{{ __('Video & Image') }} <span>{{ __('Gallery') }}</span></h1>
                    <p>{{ __('Explore our latest videos and photos showcasing our work, services, and achievements.') }}</p>
                    <div class="media-gallery-hero-rule"></div>
                </div>
                <div class="media-gallery-hero-art" aria-hidden="true">
                    <div class="media-gallery-art-card media-gallery-art-card-one"><i class="fas fa-play"></i></div>
                    <div class="media-gallery-art-card media-gallery-art-card-two"><i class="fas fa-image"></i></div>
                    <div class="media-gallery-art-card media-gallery-art-card-three"><i class="fas fa-camera"></i></div>
                </div>
            </div>
        </div>

        <div class="container media-gallery-content">
            <div class="media-gallery-toolbar">
                <div class="media-gallery-tabs" role="group" aria-label="{{ __('Filter media type') }}">
                    <button type="button" class="media-gallery-tab is-active" data-gallery-type="all">
                        <i class="fas fa-layer-group"></i>{{ __('All') }}
                    </button>
                    <button type="button" class="media-gallery-tab" data-gallery-type="video">
                        <i class="fas fa-play"></i>{{ __('Videos') }}
                    </button>
                    <button type="button" class="media-gallery-tab" data-gallery-type="image">
                        <i class="far fa-image"></i>{{ __('Images') }}
                    </button>
                </div>
                <span class="media-gallery-count">{{ trans_choice(':count moments', $galleryItems->count(), ['count' => $galleryItems->count()]) }}</span>
            </div>

            <div class="media-gallery-categories" role="group" aria-label="{{ __('Filter by category') }}">
                <button type="button" class="media-gallery-category is-active" data-gallery-category="all">{{ __('All') }}</button>
                @foreach (['our-work' => __('Our Work'), 'team' => __('Team'), 'office' => __('Office'), 'events' => __('Events'), 'others' => __('Others')] as $value => $label)
                    <button type="button" class="media-gallery-category" data-gallery-category="{{ $value }}">{{ $label }}</button>
                @endforeach
            </div>

            <div class="media-gallery-section-heading" data-gallery-heading="video">
                <div>
                    <span class="media-gallery-kicker">{{ __('Watch & discover') }}</span>
                    <h2>{{ __('Featured videos') }}</h2>
                </div>
                <span class="media-gallery-heading-icon"><i class="fas fa-play"></i></span>
            </div>
            <div class="media-gallery-grid media-gallery-video-grid" data-gallery-group="video">
                @foreach ($galleryItems->where('media_type', 'video') as $item)
                    <article class="media-gallery-card media-gallery-video-card gallery-item"
                        data-media-type="video" data-category="{{ $item->category }}" data-orientation="{{ $item->orientation }}">
                        <button type="button" class="media-gallery-card-open"
                            data-gallery-open="video" data-embed-url="{{ $item->youtube_embed_url }}"
                            aria-label="{{ __('Play :title', ['title' => $item->title]) }}">
                            <span class="media-gallery-thumb">
                                <img src="{{ asset($item->media_path) }}" alt="{{ $item->title }}" loading="lazy">
                                <span class="media-gallery-play"><i class="fas fa-play"></i></span>
                                <span class="media-gallery-type-pill"><i class="fab fa-youtube"></i>{{ __('Video') }}</span>
                            </span>
                        </button>
                        <div class="media-gallery-card-caption">
                            <span class="media-gallery-card-accent"></span>
                            <div>
                                <h3>{{ $item->title }}</h3>
                                @if ($item->description)
                                    <p>{{ $item->description }}</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="media-gallery-section-heading media-gallery-images-heading" data-gallery-heading="image">
                <div>
                    <span class="media-gallery-kicker">{{ __('A closer look') }}</span>
                    <h2>{{ __('Photo highlights') }}</h2>
                </div>
                <span class="media-gallery-heading-icon"><i class="far fa-image"></i></span>
            </div>
            <div class="media-gallery-grid media-gallery-image-grid" data-gallery-group="image">
                @foreach ($galleryItems->where('media_type', 'image') as $item)
                    <article class="media-gallery-card media-gallery-image-card gallery-item"
                        data-media-type="image" data-category="{{ $item->category }}" data-orientation="{{ $item->orientation }}">
                        <button type="button" class="media-gallery-card-open"
                            data-gallery-open="image" data-image-url="{{ asset($item->media_path) }}"
                            data-image-title="{{ $item->title }}"
                            aria-label="{{ __('View image: :title', ['title' => $item->title]) }}">
                            <span class="media-gallery-thumb">
                                <img src="{{ asset($item->media_path) }}" alt="{{ $item->title }}" loading="lazy">
                                <span class="media-gallery-zoom"><i class="fas fa-search-plus"></i></span>
                            </span>
                        </button>
                        <div class="media-gallery-card-caption">
                            <span class="media-gallery-card-accent"></span>
                            <div>
                                <h3>{{ $item->title }}</h3>
                                @if ($item->description)
                                    <p>{{ $item->description }}</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="media-gallery-empty {{ $galleryItems->isEmpty() ? '' : 'd-none' }}" id="gallery-empty">
                {{ __('Our gallery is being curated. Please check back soon.') }}
            </p>
            <div class="media-gallery-load-more-wrap">
                <span></span>
                <button type="button" id="gallery-load-more" class="media-gallery-load-more">
                    {{ __('Load more') }} <i class="fas fa-chevron-down"></i>
                </button>
                <span></span>
            </div>
        </div>
    </section>

    <div class="media-gallery-lightbox" id="gallery-lightbox" aria-hidden="true" role="dialog"
        aria-modal="true" aria-label="{{ __('Gallery media viewer') }}">
        <button type="button" class="media-gallery-lightbox-close" aria-label="{{ __('Close viewer') }}">
            <i class="fas fa-times"></i>
        </button>
        <div class="media-gallery-lightbox-content">
            <img class="media-gallery-lightbox-image" alt="" hidden>
            <iframe class="media-gallery-lightbox-video" title="{{ __('Gallery video') }}"
                allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen hidden></iframe>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .media-gallery-page {
            --gallery-primary: var(--tg-theme-primary, #155eef);
            --gallery-secondary: var(--tg-theme-secondary, #163b7a);
            --gallery-ink: var(--tg-common-color-dark, #14213d);
            --gallery-muted: #60708a;
            --gallery-line: #e7edf7;
            overflow: hidden;
            background: #f7f9fd;
            color: var(--gallery-ink);
        }

        .media-gallery-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, color-mix(in srgb, var(--gallery-primary) 4%, white) 0%, color-mix(in srgb, var(--gallery-primary) 10%, white) 56%, color-mix(in srgb, var(--gallery-primary) 4%, white) 100%);
        }

        .media-gallery-hero:after {
            position: absolute;
            right: -100px;
            bottom: -240px;
            width: 520px;
            height: 520px;
            border: 1px solid color-mix(in srgb, var(--gallery-primary) 14%, transparent);
            border-radius: 50%;
            content: "";
            box-shadow: 0 0 0 35px color-mix(in srgb, var(--gallery-primary) 4%, transparent), 0 0 0 75px color-mix(in srgb, var(--gallery-primary) 3%, transparent);
        }

        .media-gallery-hero-inner {
            position: relative;
            z-index: 1;
            display: flex;
            min-height: 300px;
            align-items: center;
            justify-content: space-between;
            padding-top: 54px;
            padding-bottom: 60px;
        }

        .media-gallery-hero-copy {
            max-width: 570px;
        }

        .media-gallery-eyebrow,
        .media-gallery-kicker {
            color: var(--gallery-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .media-gallery-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 14px;
        }

        .media-gallery-eyebrow span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gallery-primary);
            box-shadow: 0 0 0 5px color-mix(in srgb, var(--gallery-primary) 10%, transparent);
        }

        .media-gallery-hero h1 {
            margin: 0 0 12px;
            color: var(--gallery-ink);
            font-size: clamp(38px, 5vw, 58px);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.05;
        }

        .media-gallery-hero h1 span {
            color: var(--gallery-primary);
        }

        .media-gallery-hero-copy p {
            max-width: 450px;
            margin: 0;
            color: var(--gallery-muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .media-gallery-hero-rule {
            width: 56px;
            height: 4px;
            margin-top: 21px;
            border-radius: 10px;
            background: var(--gallery-primary);
        }

        .media-gallery-hero-art {
            position: relative;
            width: 410px;
            height: 210px;
            margin-right: 15px;
        }

        .media-gallery-hero-art:before {
            position: absolute;
            top: 4px;
            left: 67px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: color-mix(in srgb, var(--gallery-primary) 10%, transparent);
            content: "";
        }

        .media-gallery-art-card {
            position: absolute;
            display: grid;
            width: 145px;
            height: 155px;
            place-items: center;
            border: 7px solid #fff;
            border-radius: 20px;
            background: linear-gradient(145deg, var(--gallery-primary), var(--gallery-secondary));
            box-shadow: 0 18px 35px rgba(25, 55, 105, .2);
            color: #fff;
            font-size: 37px;
            transform: rotate(-10deg);
        }

        .media-gallery-art-card-one { top: 35px; left: 0; }
        .media-gallery-art-card-two {
            z-index: 1;
            top: 8px;
            left: 130px;
            background: linear-gradient(145deg, var(--gallery-secondary), var(--gallery-primary));
            transform: rotate(7deg);
        }
        .media-gallery-art-card-three {
            top: 42px;
            right: 0;
            background: linear-gradient(145deg, var(--gallery-primary), #6f9cff);
            transform: rotate(13deg);
        }

        .media-gallery-content {
            position: relative;
            z-index: 2;
            padding-top: 0;
            padding-bottom: 74px;
        }

        .media-gallery-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border: 1px solid rgba(220, 229, 244, .9);
            border-radius: 18px;
            background: rgba(255, 255, 255, .92);
            box-shadow: 0 10px 28px rgba(31, 57, 97, .06);
            transform: translateY(-26px);
        }

        .media-gallery-tabs {
            display: inline-flex;
            gap: 5px;
            padding: 5px;
            border-radius: 14px;
            background: #f1f5fc;
        }

        .media-gallery-tab,
        .media-gallery-category {
            border: 0;
            cursor: pointer;
            font-family: inherit;
            font-weight: 700;
            transition: color .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .media-gallery-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 17px;
            border-radius: 11px;
            background: transparent;
            color: var(--gallery-ink);
            font-size: 13px;
        }

        .media-gallery-tab.is-active {
            background: var(--gallery-primary);
            box-shadow: 0 6px 14px color-mix(in srgb, var(--gallery-primary) 20%, transparent);
            color: #fff;
        }

        .media-gallery-count {
            color: var(--gallery-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .media-gallery-categories {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 9px;
            margin: -7px 0 35px;
        }

        .media-gallery-category {
            padding: 9px 18px;
            border: 1px solid #e2eaf7;
            border-radius: 30px;
            background: #fff;
            color: #42526d;
            font-size: 12px;
        }

        .media-gallery-category:hover,
        .media-gallery-category.is-active {
            border-color: var(--gallery-primary);
            background: var(--gallery-primary);
            box-shadow: 0 7px 16px color-mix(in srgb, var(--gallery-primary) 15%, transparent);
            color: #fff;
        }

        .media-gallery-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0 0 17px;
        }

        .media-gallery-section-heading h2 {
            margin: 4px 0 0;
            color: var(--gallery-ink);
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .media-gallery-heading-icon {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 13px;
            background: color-mix(in srgb, var(--gallery-primary) 9%, white);
            color: var(--gallery-primary);
        }

        .media-gallery-grid {
            display: grid;
            gap: 18px;
        }

        .media-gallery-video-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-bottom: 37px;
        }

        .media-gallery-image-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }

        .media-gallery-card {
            overflow: hidden;
            border: 1px solid #e6ecf6;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 8px 18px rgba(26, 54, 95, .07);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .media-gallery-card:hover {
            box-shadow: 0 16px 30px rgba(26, 54, 95, .13);
            transform: translateY(-4px);
        }

        .media-gallery-card-open {
            display: block;
            width: 100%;
            padding: 0;
            overflow: hidden;
            border: 0;
            background: #e8eef8;
            cursor: pointer;
        }

        .media-gallery-thumb {
            position: relative;
            display: block;
            overflow: hidden;
            aspect-ratio: 16 / 9;
        }

        .media-gallery-image-card .media-gallery-thumb {
            aspect-ratio: 1 / .77;
        }

        .media-gallery-card[data-orientation="portrait"] .media-gallery-thumb {
            aspect-ratio: 4 / 5;
        }

        .media-gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .media-gallery-card:hover .media-gallery-thumb img {
            transform: scale(1.055);
        }

        .media-gallery-play,
        .media-gallery-zoom {
            position: absolute;
            top: 50%;
            left: 50%;
            display: grid;
            width: 58px;
            height: 58px;
            place-items: center;
            border: 2px solid rgba(255, 255, 255, .95);
            border-radius: 50%;
            background: rgba(12, 31, 60, .4);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .18);
            color: #fff;
            font-size: 19px;
            transform: translate(-50%, -50%);
            transition: background .2s ease, transform .2s ease;
        }

        .media-gallery-card-open:hover .media-gallery-play,
        .media-gallery-card-open:hover .media-gallery-zoom {
            background: var(--gallery-primary);
            transform: translate(-50%, -50%) scale(1.08);
        }

        .media-gallery-image-card .media-gallery-zoom {
            top: auto;
            right: 10px;
            bottom: 10px;
            left: auto;
            width: 31px;
            height: 31px;
            border: 0;
            font-size: 13px;
            transform: none;
        }

        .media-gallery-type-pill {
            position: absolute;
            top: 11px;
            right: 11px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 20px;
            background: rgba(9, 22, 43, .58);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .media-gallery-card-caption {
            display: flex;
            gap: 10px;
            min-height: 57px;
            padding: 11px 12px;
        }

        .media-gallery-card-accent {
            width: 3px;
            flex: 0 0 3px;
            border-radius: 5px;
            background: var(--gallery-primary);
        }

        .media-gallery-card-caption h3 {
            margin: 0;
            color: var(--gallery-ink);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.4;
        }

        .media-gallery-card-caption p {
            margin: 2px 0 0;
            color: var(--gallery-muted);
            font-size: 11px;
            line-height: 1.45;
        }

        .gallery-item.is-hidden,
        [data-gallery-group].is-hidden,
        [data-gallery-heading].is-hidden {
            display: none !important;
        }

        .media-gallery-empty {
            margin: 34px 0;
            padding: 30px;
            border: 1px dashed #d4dfef;
            border-radius: 16px;
            background: #fff;
            color: var(--gallery-muted);
            text-align: center;
        }

        .media-gallery-load-more-wrap {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 28px;
        }

        .media-gallery-load-more-wrap > span {
            height: 1px;
            flex: 1;
            background: #dce5f2;
        }

        .media-gallery-load-more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 23px;
            border: 0;
            border-radius: 30px;
            background: var(--gallery-primary);
            box-shadow: 0 8px 20px color-mix(in srgb, var(--gallery-primary) 20%, transparent);
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: 800;
            text-transform: none;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .media-gallery-load-more:hover {
            box-shadow: 0 11px 24px color-mix(in srgb, var(--gallery-primary) 27%, transparent);
            color: #fff;
            transform: translateY(-2px);
        }

        .media-gallery-lightbox {
            position: fixed;
            z-index: 99999;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 5vh 5vw;
            background: rgba(5, 12, 25, .92);
        }

        .media-gallery-lightbox.is-open {
            display: flex;
        }

        .media-gallery-lightbox-content {
            display: flex;
            width: min(1050px, 100%);
            height: min(78vh, 700px);
            align-items: center;
            justify-content: center;
        }

        .media-gallery-lightbox-image {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
            object-fit: contain;
        }

        .media-gallery-lightbox-video {
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 10px;
            background: #000;
        }

        .media-gallery-lightbox-close {
            position: absolute;
            top: 20px;
            right: 24px;
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            cursor: pointer;
            font-size: 18px;
        }

        @media (max-width: 991px) {
            .media-gallery-hero-inner { gap: 20px; }
            .media-gallery-hero-copy { flex: 1 1 auto; min-width: 0; }
            .media-gallery-hero-art { flex: 0 0 300px; width: 300px; margin-right: 0; transform: scale(.8); transform-origin: right center; }
            .media-gallery-image-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 767px) {
            .media-gallery-hero-inner { min-height: 275px; padding-top: 45px; padding-bottom: 65px; }
            .media-gallery-hero-art { display: none; }
            .media-gallery-hero h1 { font-size: 40px; }
            .media-gallery-toolbar { align-items: flex-start; flex-direction: column; gap: 12px; padding: 14px; }
            .media-gallery-tabs { width: 100%; }
            .media-gallery-tab { flex: 1; justify-content: center; padding: 10px 8px; }
            .media-gallery-categories { justify-content: flex-start; gap: 7px; margin-bottom: 28px; }
            .media-gallery-category { padding: 8px 12px; }
            .media-gallery-video-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .media-gallery-image-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .media-gallery-card-caption { min-height: 52px; padding: 9px; }
            .media-gallery-card-caption h3 { font-size: 12px; }
        }

        @media (max-width: 480px) {
            .media-gallery-video-grid { grid-template-columns: 1fr; }
            .media-gallery-image-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .media-gallery-section-heading h2 { font-size: 21px; }
            .media-gallery-play { width: 48px; height: 48px; }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            const page = document.querySelector('.media-gallery-page');
            if (!page) return;

            const items = Array.from(page.querySelectorAll('.gallery-item'));
            const groups = Array.from(page.querySelectorAll('[data-gallery-group]'));
            const headings = Array.from(page.querySelectorAll('[data-gallery-heading]'));
            const typeButtons = Array.from(page.querySelectorAll('[data-gallery-type]'));
            const categoryButtons = Array.from(page.querySelectorAll('[data-gallery-category]'));
            const loadMore = document.getElementById('gallery-load-more');
            const emptyMessage = document.getElementById('gallery-empty');
            const lightbox = document.getElementById('gallery-lightbox');
            const lightboxImage = lightbox.querySelector('.media-gallery-lightbox-image');
            const lightboxVideo = lightbox.querySelector('.media-gallery-lightbox-video');
            let selectedType = 'all';
            let selectedCategory = 'all';
            let visibleVideos = 3;
            let visibleImages = 10;

            function applyFilters() {
                let matchingCount = 0;
                let hiddenCount = 0;

                groups.forEach(function (group) {
                    const mediaType = group.dataset.galleryGroup;
                    const typeAllowed = selectedType === 'all' || selectedType === mediaType;
                    const groupItems = items.filter(function (item) {
                        return item.dataset.mediaType === mediaType;
                    });
                    let shown = 0;
                    const limit = mediaType === 'video' ? visibleVideos : visibleImages;

                    groupItems.forEach(function (item) {
                        const matches = (selectedCategory === 'all' || item.dataset.category === selectedCategory);
                        item.classList.toggle('d-none', !matches);
                        item.classList.add('is-hidden');
                        if (!matches || !typeAllowed) return;
                        matchingCount++;
                        if (typeAllowed && shown < limit) {
                            item.classList.remove('is-hidden');
                            shown++;
                        } else {
                            hiddenCount++;
                        }
                    });

                    group.classList.toggle('is-hidden', !typeAllowed || shown === 0);
                    const heading = headings.find(function (element) {
                        return element.dataset.galleryHeading === mediaType;
                    });
                    if (heading) heading.classList.toggle('is-hidden', !typeAllowed || shown === 0);
                });

                emptyMessage.classList.toggle('d-none', matchingCount > 0);
                loadMore.classList.toggle('d-none', hiddenCount === 0);
            }

            typeButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    selectedType = button.dataset.galleryType;
                    typeButtons.forEach(function (tab) {
                        tab.classList.toggle('is-active', tab === button);
                    });
                    applyFilters();
                });
            });

            categoryButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    selectedCategory = button.dataset.galleryCategory;
                    categoryButtons.forEach(function (category) {
                        category.classList.toggle('is-active', category === button);
                    });
                    applyFilters();
                });
            });

            loadMore.addEventListener('click', function () {
                visibleVideos += 3;
                visibleImages += 10;
                applyFilters();
            });

            function closeLightbox() {
                lightbox.classList.remove('is-open');
                lightbox.setAttribute('aria-hidden', 'true');
                lightboxVideo.src = '';
                lightboxVideo.hidden = true;
                lightboxImage.hidden = true;
                document.body.style.overflow = '';
            }

            page.querySelectorAll('[data-gallery-open]').forEach(function (button) {
                button.addEventListener('click', function () {
                    lightbox.classList.add('is-open');
                    lightbox.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                    if (button.dataset.galleryOpen === 'video') {
                        lightboxVideo.src = button.dataset.embedUrl;
                        lightboxVideo.hidden = false;
                    } else {
                        lightboxImage.src = button.dataset.imageUrl;
                        lightboxImage.alt = button.dataset.imageTitle;
                        lightboxImage.hidden = false;
                    }
                    lightbox.querySelector('.media-gallery-lightbox-close').focus();
                });
            });

            lightbox.querySelector('.media-gallery-lightbox-close').addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', function (event) {
                if (event.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && lightbox.classList.contains('is-open')) closeLightbox();
            });

            applyFilters();
        })();
    </script>
@endpush
