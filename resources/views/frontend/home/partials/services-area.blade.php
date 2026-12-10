@if ($services->isNotEmpty())
    <section class="home-services-area section-py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-9">
                    <div class="section__title text-center mb-40">
                        <span class="sub-title">{{ __('Our Services') }}</span>
                        <h2 class="title">{{ __('Services We Provide') }}</h2>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-xl-4 col-md-6">
                        <article class="home-service-card h-100">
                            @if ($service->cover_image || $service->icon)
                                <div class="home-service-card__image">
                                    <img src="{{ asset($service->cover_image ?: $service->icon) }}"
                                        alt="{{ $service->translation?->name ?? $service->slug }}" loading="lazy"
                                        class="home-service-card__image-content">
                                </div>
                            @endif
                            <div class="home-service-card__content">
                                <h3>{{ $service->translation?->name ?? $service->slug }}</h3>
                                @if ($service->translation?->description)
                                    <p>{{ $service->translation->description }}</p>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .home-services-area {
            padding: 72px 0;
            background: #f8f9fc;
        }

        .home-service-card {
            overflow: hidden;
            border: 1px solid #e8ebf2;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(27, 39, 68, .06);
        }

        .home-service-card__image {
            display: grid;
            height: 190px;
            place-items: center;
            overflow: hidden;
            background: #f1f3f8;
        }

        .home-service-card__image-content {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .home-service-card__content {
            padding: 22px;
        }

        .home-service-card__content h3 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .home-service-card__content p {
            margin: 0;
        }
    </style>
@endif
