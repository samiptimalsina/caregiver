<section class="business-category-area">
    <div class="container">
        <div class="business-category-heading">
            <span class="business-category-kicker">{{ __('Our Top Categories') }}</span>
            <h2>{{ __('Your Creative and Passionate Business Coach') }}</h2>
            <p>{{ __('Explore our popular categories and find the right course to grow your skills.') }}</p>
        </div>

        <div class="row">
            @foreach ($trendingCategories as $category)
                <div class="col-lg-4 col-md-6">
                    <a class="business-category-card"
                        href="{{ route('courses', ['main_category' => $category->slug]) }}">
                        <span class="business-category-art" aria-hidden="true">
                            <span class="business-category-art-orbit"></span>
                            <span class="business-category-icon">
                                <img src="{{ asset($category->icon) }}" alt="">
                            </span>
                            <span class="business-category-dots"></span>
                        </span>
                        <span class="business-category-info">
                            <span class="business-category-name">
                                {{ $category->translation_name ?? $category?->name }}
                            </span>
                            <span class="business-category-course-count">
                                {{ $category?->total_courses }} {{ __('Courses') }}
                            </span>
                        </span>
                        <span class="business-category-arrow" aria-hidden="true">
                            <i class="fas fa-arrow-right"></i>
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
        padding: 100px 0 90px;
        background:
            radial-gradient(ellipse at 0 0, color-mix(in srgb, var(--tg-theme-primary) 12%, transparent), transparent 28%),
            radial-gradient(ellipse at 100% 100%, color-mix(in srgb, var(--tg-theme-secondary) 12%, transparent), transparent 26%),
            var(--tg-common-color-white);
    }

    .business-category-heading {
        max-width: 760px;
        margin: 0 auto 42px;
        text-align: center;
    }

    .business-category-kicker {
        display: inline-block;
        margin-bottom: 12px;
        color: var(--tg-theme-primary);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .business-category-heading h2 {
        margin: 0 0 12px;
        color: var(--tg-heading-color);
        font-size: clamp(30px, 4vw, 46px);
        font-weight: 700;
        letter-spacing: -.035em;
        line-height: 1.15;
    }

    .business-category-heading p {
        max-width: 680px;
        margin: 0 auto;
        color: var(--tg-body-color);
        font-size: 17px;
        line-height: 1.55;
    }

    .business-category-area .row {
        row-gap: 24px;
    }

    .business-category-card {
        position: relative;
        display: flex;
        min-height: 250px;
        flex-direction: column;
        overflow: hidden;
        height: 100%;
        color: inherit;
        background: var(--tg-common-color-white);
        border: 1px solid color-mix(in srgb, var(--tg-theme-primary) 10%, transparent);
        border-radius: 22px;
        box-shadow: 0 10px 30px color-mix(in srgb, var(--tg-common-color-black) 8%, transparent);
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .business-category-card:hover {
        transform: translateY(-5px);
        color: inherit;
        border-color: color-mix(in srgb, var(--tg-theme-primary) 38%, var(--tg-common-color-white));
        box-shadow: 0 18px 38px color-mix(in srgb, var(--tg-common-color-black) 14%, transparent);
    }

    .business-category-art {
        position: relative;
        display: grid;
        min-height: 168px;
        flex: 1 0 168px;
        place-items: center;
        overflow: hidden;
        background: linear-gradient(
            135deg,
            color-mix(in srgb, var(--tg-theme-primary) 12%, var(--tg-common-color-white)) 0%,
            color-mix(in srgb, var(--tg-theme-secondary) 5%, var(--tg-common-color-white)) 56%,
            color-mix(in srgb, var(--tg-theme-primary) 9%, var(--tg-common-color-white)) 100%
        );
    }

    .business-category-art::before {
        position: absolute;
        top: -74px;
        left: -18px;
        width: 220px;
        height: 220px;
        border: 1px solid color-mix(in srgb, var(--tg-theme-primary) 11%, transparent);
        border-radius: 50%;
        content: "";
    }

    .business-category-art-orbit {
        position: absolute;
        right: -42px;
        bottom: -132px;
        width: 250px;
        height: 250px;
        background: color-mix(in srgb, var(--tg-theme-secondary) 12%, transparent);
        border-radius: 50%;
    }

    .business-category-icon {
        position: relative;
        z-index: 1;
        display: grid;
        width: 96px;
        height: 96px;
        place-items: center;
        padding: 20px;
        background: var(--tg-common-color-white);
        border: 1px solid color-mix(in srgb, var(--tg-theme-primary) 12%, transparent);
        border-radius: 50%;
        box-shadow: 0 10px 25px color-mix(in srgb, var(--tg-theme-primary) 13%, transparent);
        transition: transform .25s ease;
    }

    .business-category-icon img {
        display: block;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .business-category-card:hover .business-category-icon {
        transform: scale(1.06);
    }

    .business-category-dots {
        position: absolute;
        top: 20px;
        right: 22px;
        width: 38px;
        height: 38px;
        background-image: radial-gradient(color-mix(in srgb, var(--tg-theme-primary) 24%, transparent) 3px, transparent 3px);
        background-size: 14px 14px;
    }

    .business-category-info {
        display: flex;
        min-height: 78px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 20px 17px 22px;
    }

    .business-category-name {
        color: var(--tg-heading-color);
        font-size: 18px;
        font-weight: 600;
        line-height: 1.3;
    }

    .business-category-course-count {
        flex: 0 0 auto;
        padding: 6px 10px;
        color: var(--tg-theme-primary);
        background: color-mix(in srgb, var(--tg-theme-primary) 9%, var(--tg-common-color-white));
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .business-category-arrow {
        position: absolute;
        right: 18px;
        bottom: 88px;
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        color: var(--tg-common-color-white);
        background: var(--tg-theme-primary);
        border: 3px solid var(--tg-common-color-white);
        border-radius: 50%;
        font-size: 11px;
        opacity: 0;
        transform: translateX(-5px);
        transition: opacity .2s ease, transform .2s ease;
    }

    .business-category-card:hover .business-category-arrow,
    .business-category-card:focus-visible .business-category-arrow {
        opacity: 1;
        transform: translateX(0);
    }

    .business-category-card:focus-visible {
        outline: 3px solid var(--tg-theme-primary);
        outline-offset: 3px;
    }

    @media (max-width: 767.98px) {
        .business-category-area {
            padding: 72px 0 64px;
        }

        .business-category-heading {
            margin-bottom: 30px;
        }

        .business-category-heading p {
            font-size: 15px;
        }

        .business-category-info {
            padding-right: 16px;
            padding-left: 18px;
        }

        .business-category-name {
            font-size: 16px;
        }
    }
</style>
