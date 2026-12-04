<section class="business-category-area">
    <div class="container">
        <div class="business-category-heading">
            <div class="business-category-flourish" aria-hidden="true">
                <span></span>
                <i class="fas fa-spa"></i>
                <span></span>
            </div>
            <span class="business-category-kicker">{{ __('Our Top Categories') }}</span>
            <h2>{{ __('Your Creative and Passionate Business Coach') }}</h2>
            <p>{{ __('Explore our popular categories and find the right course to grow your skills.') }}</p>
        </div>

        <div class="row business-category-grid">
            @foreach ($trendingCategories as $category)
                <div class="col-xl-4 col-md-6">
                    <a class="business-category-card"
                        href="{{ route('courses', ['main_category' => $category->slug]) }}">
                        <span class="business-category-image">
                            @if ($category->cover_image)
                                <img src="{{ asset($category->cover_image) }}"
                                    alt="{{ $category->translation_name ?? $category?->name }}" loading="lazy">
                            @else
                                <span class="business-category-placeholder">
                                    <img src="{{ asset($category->icon) }}" alt="" loading="lazy">
                                </span>
                            @endif
                        </span>
                        <span class="business-category-content">
                            <span class="business-category-icon">
                                <img src="{{ asset($category->icon) }}" alt="" loading="lazy">
                            </span>
                            <span class="business-category-info">
                                <span class="business-category-name">
                                    {{ $category->translation_name ?? $category?->name }}
                                </span>
                                <span class="business-category-course-count">
                                    {{ $category?->total_courses }} {{ __('Courses') }}
                                </span>
                            </span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .business-category-area {
        position: relative;
        overflow: hidden;
        padding: 48px 0 92px;
        background:
            radial-gradient(ellipse at 0 0, color-mix(in srgb, var(--tg-theme-primary) 9%, transparent), transparent 30%),
            radial-gradient(ellipse at 100% 100%, color-mix(in srgb, var(--tg-theme-secondary) 10%, transparent), transparent 28%),
            #fff;
    }

    .business-category-heading {
        max-width: 780px;
        margin: 0 auto 38px;
        text-align: center;
    }

    .business-category-flourish {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 12px;
        color: var(--tg-theme-primary);
        font-size: 19px;
    }

    .business-category-flourish span {
        width: 48px;
        height: 3px;
        background: color-mix(in srgb, var(--tg-theme-primary) 35%, transparent);
        border-radius: 3px;
    }

    .business-category-kicker {
        display: block;
        margin-bottom: 8px;
        color: var(--tg-theme-primary);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .business-category-heading h2 {
        margin: 0 0 12px;
        color: var(--tg-heading-color);
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 700;
        letter-spacing: -.035em;
        line-height: 1.15;
    }

    .business-category-heading p {
        max-width: 700px;
        margin: 0 auto;
        color: var(--tg-body-color);
        font-size: 17px;
        line-height: 1.5;
    }

    .business-category-grid {
        row-gap: 26px;
    }

    .business-category-card {
        display: block;
        height: 100%;
        overflow: hidden;
        color: inherit;
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--tg-theme-primary) 14%, transparent);
        border-radius: 22px;
        box-shadow: 0 10px 28px color-mix(in srgb, var(--tg-theme-primary) 9%, transparent);
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .business-category-card:hover {
        transform: translateY(-4px);
        color: inherit;
        border-color: color-mix(in srgb, var(--tg-theme-primary) 42%, transparent);
        box-shadow: 0 16px 34px color-mix(in srgb, var(--tg-theme-primary) 15%, transparent);
    }

    .business-category-image {
        position: relative;
        display: block;
        height: 178px;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 20% 20%, color-mix(in srgb, var(--tg-theme-secondary) 28%, #fff), transparent 55%),
            color-mix(in srgb, var(--tg-theme-primary) 12%, #fff);
    }

    .business-category-image > img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .business-category-card:hover .business-category-image > img {
        transform: scale(1.04);
    }

    .business-category-placeholder {
        display: grid;
        width: 100%;
        height: 100%;
        place-items: center;
    }

    .business-category-placeholder img {
        max-width: 84px;
        max-height: 84px;
        object-fit: contain;
    }

    .business-category-content {
        position: relative;
        display: flex;
        min-height: 78px;
        align-items: center;
        gap: 14px;
        padding: 0 18px 14px;
    }

    .business-category-icon {
        position: relative;
        display: grid;
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        place-items: center;
        margin-top: -24px;
        background: var(--tg-theme-primary);
        border: 4px solid #fff;
        border-radius: 50%;
        box-shadow: 0 4px 12px color-mix(in srgb, var(--tg-theme-primary) 24%, transparent);
    }

    .business-category-icon img {
        max-width: 34px;
        max-height: 34px;
        object-fit: contain;
        filter: brightness(0) invert(1);
    }

    .business-category-info {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 3px;
        padding-top: 9px;
    }

    .business-category-name {
        color: var(--tg-heading-color);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.25;
    }

    .business-category-course-count {
        color: var(--tg-theme-secondary);
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 575px) {
        .business-category-area {
            padding: 40px 0 64px;
        }

        .business-category-heading {
            margin-bottom: 28px;
        }

        .business-category-heading p {
            font-size: 15px;
        }

        .business-category-image {
            height: 190px;
        }
    }
</style>
