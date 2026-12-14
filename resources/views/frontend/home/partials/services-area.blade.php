@if ($services->isNotEmpty())
    <section class="home-services-area" aria-labelledby="home-services-title">
        <div class="container">
            <div class="home-services-heading">
                <div class="home-services-flourish" aria-hidden="true">
                    <span></span>
                    <i class="fas fa-spa"></i>
                    <span></span>
                </div>
                <span class="home-services-kicker">{{ __('Our Services') }}</span>
                <h2 id="home-services-title">{{ __('Services We Provide') }}</h2>
            </div>

            <div class="row g-3">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <a class="home-service-card" href="#">
                            <span class="home-service-icon" aria-hidden="true">
                                @if ($service->icon)
                                    <img src="{{ asset($service->icon) }}" alt="" loading="lazy">
                                @else
                                    <i class="fas fa-hand-holding-heart"></i>
                                @endif
                            </span>
                            <span class="home-service-name">
                                {{ $service->translation?->name ?? $service->slug }}
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .home-services-area {
            padding: 24px 0 32px;
            background: #fff;
        }

        .home-services-heading {
            margin: 0 auto 20px;
            text-align: center;
        }

        .home-services-flourish {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 5px;
            color: var(--tg-theme-primary);
            font-size: 15px;
        }

        .home-services-flourish span {
            width: 32px;
            height: 2px;
            background: color-mix(in srgb, var(--tg-theme-primary) 35%, transparent);
            border-radius: 2px;
        }

        .home-services-kicker {
            display: block;
            margin-bottom: 3px;
            color: var(--tg-theme-primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .home-services-heading h2 {
            margin: 0;
            color: var(--tg-heading-color);
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 700;
            line-height: 1.2;
        }

        .home-service-card {
            display: flex;
            min-height: 94px;
            align-items: center;
            gap: 16px;
            padding: 12px 20px;
            color: var(--tg-heading-color);
            background: #fff;
            border: 1px solid color-mix(in srgb, var(--tg-theme-primary) 18%, transparent);
            border-radius: 30px;
            box-shadow: 0 10px 24px color-mix(in srgb, var(--tg-theme-primary) 9%, transparent);
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .home-service-card:hover,
        .home-service-card:focus-visible {
            color: var(--tg-heading-color);
            border-color: color-mix(in srgb, var(--tg-theme-primary) 45%, transparent);
            box-shadow: 0 12px 28px color-mix(in srgb, var(--tg-theme-primary) 15%, transparent);
            transform: translateY(-2px);
        }

        .home-service-card:focus-visible {
            outline: 2px solid var(--tg-theme-primary);
            outline-offset: 3px;
        }

        .home-service-icon {
            display: grid;
            width: 68px;
            height: 68px;
            flex: 0 0 68px;
            place-items: center;
            background: var(--tg-theme-primary);
            border: 5px solid #fff;
            border-radius: 50%;
            box-shadow: 0 0 0 1px color-mix(in srgb, var(--tg-theme-primary) 16%, transparent),
                0 4px 12px color-mix(in srgb, var(--tg-theme-primary) 22%, transparent);
            color: #fff;
            font-size: 25px;
        }

        .home-service-icon img {
            max-width: 34px;
            max-height: 34px;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .home-service-name {
            flex: 1;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.3;
        }

        .home-service-arrow {
            flex: 0 0 auto;
            color: var(--tg-theme-primary);
            font-size: 18px;
        }

        @media (max-width: 575px) {
            .home-services-area {
                padding: 18px 0 24px;
            }

            .home-service-card {
                min-height: 82px;
                gap: 12px;
                padding: 10px 16px;
                border-radius: 26px;
            }

            .home-service-icon {
                width: 60px;
                height: 60px;
                flex-basis: 60px;
            }

            .home-service-name {
                font-size: 16px;
            }
        }
    </style>
@endif
