@if ($services->isNotEmpty())
    <section class="home-services-area" aria-label="{{ __('Our Services') }}">
        <div class="container">
            <div class="row g-3">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <a class="home-service-card" href="{{ route('services.show', ['slug' => $service->slug]) }}">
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
                            <i class="fas fa-chevron-right home-service-arrow" aria-hidden="true"></i>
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
