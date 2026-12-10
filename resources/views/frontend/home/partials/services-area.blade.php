@if ($services->isNotEmpty())
    <section class="home-services-area section-py-120">
        <div class="container">
            <div class="home-services-heading">
                <div class="home-services-flourish" aria-hidden="true">
                    <span></span>
                    <i class="fas fa-spa"></i>
                    <span></span>
                </div>
                <span class="home-services-kicker">{{ __('Our Services') }}</span>
                <h2>{{ __('Services We Provide') }}</h2>
            </div>

            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-xl-4 col-md-6">
                        <article class="home-service-card h-100">
                            <span class="home-service-image">
                                @if ($service->cover_image)
                                    <img src="{{ asset($service->cover_image) }}"
                                        alt="{{ $service->translation?->name ?? $service->slug }}" loading="lazy">
                                @elseif ($service->icon)
                                    <span class="home-service-placeholder">
                                        <img src="{{ asset($service->icon) }}" alt="" loading="lazy">
                                    </span>
                                @endif
                            </span>
                            <div class="home-service-content">
                                @if ($service->icon)
                                    <span class="home-service-icon">
                                        <img src="{{ asset($service->icon) }}" alt="" loading="lazy">
                                    </span>
                                @endif
                                <span class="home-service-info">
                                    <span class="home-service-name">
                                        {{ $service->translation?->name ?? $service->slug }}
                                    </span>
                                    @if ($service->translation?->description)
                                        <span class="home-service-description">
                                            {{ $service->translation->description }}
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .home-services-area {
            position: relative;
            overflow: hidden;
            padding: 48px 0 92px;
            background:
                radial-gradient(ellipse at 0 0, color-mix(in srgb, var(--tg-theme-primary) 9%, transparent), transparent 30%),
                radial-gradient(ellipse at 100% 100%, color-mix(in srgb, var(--tg-theme-secondary) 10%, transparent), transparent 28%),
                #fff;
        }

        .home-services-heading {
            max-width: 780px;
            margin: 0 auto 38px;
            text-align: center;
        }

        .home-services-flourish {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 12px;
            color: var(--tg-theme-primary);
            font-size: 19px;
        }

        .home-services-flourish span {
            width: 48px;
            height: 3px;
            background: color-mix(in srgb, var(--tg-theme-primary) 35%, transparent);
            border-radius: 3px;
        }

        .home-services-kicker {
            display: block;
            margin-bottom: 8px;
            color: var(--tg-theme-primary);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .home-services-heading h2 {
            margin: 0;
            color: var(--tg-heading-color);
            font-size: clamp(30px, 4vw, 44px);
            font-weight: 700;
            letter-spacing: -.035em;
            line-height: 1.15;
        }

        .home-service-card {
            display: block;
            height: 100%;
            overflow: hidden;
            color: inherit;
            background: #fff;
            border: 1px solid color-mix(in srgb, var(--tg-theme-primary) 14%, transparent);
            border-radius: 22px;
            box-shadow: 0 10px 28px color-mix(in srgb, var(--tg-theme-primary) 9%, transparent);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .home-service-card:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--tg-theme-primary) 42%, transparent);
            box-shadow: 0 16px 34px color-mix(in srgb, var(--tg-theme-primary) 15%, transparent);
        }

        .home-service-image {
            position: relative;
            display: block;
            height: 178px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 20% 20%, color-mix(in srgb, var(--tg-theme-secondary) 28%, #fff), transparent 55%),
                color-mix(in srgb, var(--tg-theme-primary) 12%, #fff);
        }

        .home-service-image > img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .home-service-card:hover .home-service-image > img {
            transform: scale(1.04);
        }

        .home-service-placeholder {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
        }

        .home-service-placeholder img {
            max-width: 84px;
            max-height: 84px;
            object-fit: contain;
        }

        .home-service-content {
            position: relative;
            display: flex;
            min-height: 78px;
            align-items: center;
            gap: 14px;
            padding: 0 18px 14px;
        }

        .home-service-icon {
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

        .home-service-icon img {
            max-width: 34px;
            max-height: 34px;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .home-service-info {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 5px;
            padding-top: 9px;
        }

        .home-service-name {
            color: var(--tg-heading-color);
            font-size: 18px;
            font-weight: 700;
            line-height: 1.25;
        }

        .home-service-description {
            color: var(--tg-body-color);
            font-size: 14px;
            line-height: 1.45;
        }

        @media (max-width: 575px) {
            .home-services-area {
                padding: 40px 0 64px;
            }

            .home-services-heading {
                margin-bottom: 28px;
            }

            .home-service-image {
                height: 190px;
            }
        }
    </style>
@endif
