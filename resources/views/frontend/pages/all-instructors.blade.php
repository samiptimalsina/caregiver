@extends('frontend.layouts.master')
@section('meta_title', __('All Instructors') . ' || ' . $setting->app_name)
@section('contents')
    <!-- breadcrumb-area -->
    <x-frontend.breadcrumb :title="__('All Instructors')" :links="[['url' => route('home'), 'text' => __('Home')], ['url' => '', 'text' => __('All Instructors')]]" />
    <!-- breadcrumb-area-end -->
    <!-- instructor-area -->
    <section class="instructor__area">
        <div class="container">
            <div class="row instructor-desktop-list">
                @foreach ($instructors as $instructor)
                    @if ($instructor->course_count > 0)
                        <div class="col-xl-4 col-sm-6">
                            <div class="instructor__item">
                                <div class="instructor__thumb">
                                    <a
                                        href="{{ route('instructor-details', ['id' => $instructor->id, 'slug' => Str::slug($instructor->name)]) }}"><img
                                            src="{{ asset($instructor->image) }}" alt="img"></a>
                                </div>
                                <div class="instructor__content">
                                    <h2 class="title"><a
                                            href="{{ route('instructor-details', ['id' => $instructor->id, 'slug' => Str::slug($instructor->name)]) }}">{{ $instructor->name }}</a>
                                    </h2>
                                    <span class="designation">{{ $instructor->job_title }}</span>
                                    <span>{{ $instructor->course_count }} {{ __('Courses') }}</span>
                                    <p class="avg-rating">
                                        <i class="fas fa-star"></i>
                                        {{ number_format($instructor->avg_rating, 1) }} {{ __('Ratings') }}
                                    </p>
                                    <div class="instructor__social">
                                        <ul class="list-wrap">
                                            @if ($instructor->facebook)
                                                <li><a href="{{ $instructor->facebook }}" aria-label="Facebook"><i
                                                            class="fab fa-facebook-f"></i></a></li>
                                            @endif
                                            @if ($instructor->twitter)
                                                <li><a href="{{ $instructor->twitter }}" aria-label="Twitter"><i
                                                            class="fab fa-twitter"></i></a></li>
                                            @endif
                                            @if ($instructor->linkedin)
                                                <li><a href="{{ $instructor->linkedin }}" aria-label="Linkedin"><i
                                                            class="fab fa-linkedin"></i></a></li>
                                            @endif
                                            @if ($instructor->github)
                                                <li><a href="{{ $instructor->github }}" aria-label="Github"><i
                                                            class="fab fa-github"></i></a></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
                <nav class="pagination__wrap mt-25">
                    {{ $instructors->links() }}
                </nav>
            </div>

            <div class="instructor-mobile-list">
                @foreach ($instructors as $instructor)
                    @if ($instructor->course_count > 0)
                        @php
                            $profileUrl = route('instructor-details', ['id' => $instructor->id, 'slug' => Str::slug($instructor->name)]);
                            $specialties = collect(preg_split('/[|,]/', (string) $instructor->job_title))
                                ->map(fn ($item) => trim($item))
                                ->filter()
                                ->take(4);
                        @endphp

                        <details class="instructor-mobile-card {{ $loop->first ? 'is-expanded' : '' }}" {{ $loop->first ? 'open' : '' }}>
                            <summary>
                                <span class="instructor-mobile-avatar">
                                    <img src="{{ asset($instructor->image) }}" alt="{{ $instructor->name }}">
                                    <span class="instructor-mobile-verified" aria-label="{{ __('Verified instructor') }}">
                                        <i class="fas fa-check"></i>
                                    </span>
                                </span>
                                <span class="instructor-mobile-heading">
                                    <a class="instructor-mobile-name" href="{{ $profileUrl }}">{{ $instructor->name }}</a>
                                    @if ($instructor->job_title)
                                        <span class="instructor-mobile-role">
                                            <i class="fas fa-user-tie" aria-hidden="true"></i>
                                            {{ $instructor->job_title }}
                                        </span>
                                    @endif
                                    <span class="instructor-mobile-rating">
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        {{ number_format($instructor->avg_rating, 1) }} {{ __('Ratings') }}
                                    </span>
                                </span>
                                <span class="instructor-mobile-arrow" aria-hidden="true">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </summary>

                            <div class="instructor-mobile-about">
                                @if ($instructor->short_bio || $instructor->bio)
                                    <h3><i class="fas fa-spa" aria-hidden="true"></i> {{ __('About') }} {{ $instructor->name }}</h3>
                                    <p>{{ strip_tags($instructor->short_bio ?: $instructor->bio) }}</p>
                                @endif

                                @if ($specialties->isNotEmpty())
                                    <div class="instructor-mobile-specialties">
                                        @foreach ($specialties as $specialty)
                                            <span><i class="fas fa-certificate" aria-hidden="true"></i>{{ $specialty }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <button class="instructor-mobile-view" type="button" onclick="this.closest('details').removeAttribute('open')">
                                    <i class="fas fa-chevron-up" aria-hidden="true"></i> {{ __('View Less') }}
                                </button>
                            </div>
                        </details>
                    @endif
                @endforeach

                <nav class="pagination__wrap mt-25">
                    {{ $instructors->links() }}
                </nav>
            </div>
        </div>
    </section>

    <style>
        .instructor-mobile-list {
            display: none;
        }

        @media (max-width: 767.98px) {
            .instructor__area {
                padding: 58px 0 40px;
                background: #fafaff;
            }

            .instructor-desktop-list {
                display: none;
            }

            .instructor-mobile-list {
                display: block;
            }

            .instructor-mobile-card {
                margin: 0 0 16px;
                overflow: hidden;
                border: 1px solid #e5e5ef;
                border-radius: 18px;
                background: #fff;
                box-shadow: 0 8px 22px rgba(49, 46, 129, .08);
            }

            .instructor-mobile-card > summary {
                display: grid;
                grid-template-columns: 82px minmax(0, 1fr) 44px;
                align-items: center;
                gap: 14px;
                min-height: 118px;
                padding: 14px 14px;
                cursor: pointer;
                list-style: none;
            }

            .instructor-mobile-card > summary::-webkit-details-marker {
                display: none;
            }

            .instructor-mobile-avatar {
                position: relative;
                display: block;
                width: 82px;
                height: 82px;
            }

            .instructor-mobile-avatar::before {
                position: absolute;
                inset: -5px;
                content: "";
                border: 3px solid #b9b1ff;
                border-right-color: #6958d6;
                border-radius: 50%;
            }

            .instructor-mobile-avatar img {
                width: 82px;
                height: 82px;
                border: 5px solid #fff;
                border-radius: 50%;
                object-fit: cover;
            }

            .instructor-mobile-verified {
                position: absolute;
                right: -2px;
                top: -2px;
                display: grid;
                width: 24px;
                height: 24px;
                place-items: center;
                border: 2px solid #fff;
                border-radius: 50%;
                background: #6958d6;
                color: #fff;
                font-size: 11px;
                z-index: 2;
            }

            .instructor-mobile-heading {
                min-width: 0;
            }

            .instructor-mobile-name {
                display: block;
                margin: 0 0 8px;
                overflow: hidden;
                color: #15127a;
                font-size: 19px;
                font-weight: 800;
                line-height: 1.15;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .instructor-mobile-role {
                display: inline-flex;
                max-width: 100%;
                align-items: center;
                gap: 7px;
                margin: 0 0 8px;
                overflow: hidden;
                padding: 7px 10px;
                border-radius: 999px;
                background: #f0efff;
                color: #4d42dc;
                font-size: 13px;
                font-weight: 700;
                line-height: 1.2;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .instructor-mobile-role i {
                flex: 0 0 auto;
                font-size: 13px;
            }

            .instructor-mobile-rating {
                display: flex;
                align-items: center;
                gap: 7px;
                color: #69657d;
                font-size: 16px;
                font-weight: 600;
            }

            .instructor-mobile-rating i {
                color: #ffb74a;
            }

            .instructor-mobile-arrow {
                display: grid;
                width: 44px;
                height: 44px;
                place-items: center;
                border-radius: 50%;
                background: #f1efff;
                color: #4d42dc;
                font-size: 18px;
            }

            .instructor-mobile-card[open] .instructor-mobile-arrow i {
                transform: rotate(-90deg);
            }

            .instructor-mobile-about {
                margin: 0 14px 14px;
                padding: 16px;
                border-radius: 14px;
                background: #f0efff;
            }

            .instructor-mobile-about h3 {
                display: flex;
                align-items: center;
                gap: 8px;
                margin: 0 0 10px;
                color: #4d42dc;
                font-size: 18px;
                font-weight: 800;
            }

            .instructor-mobile-about h3 i {
                color: #6958d6;
                font-size: 21px;
            }

            .instructor-mobile-about p {
                margin: 0;
                color: #20202b;
                font-size: 15px;
                line-height: 1.45;
            }

            .instructor-mobile-specialties {
                display: flex;
                margin: 18px 0 4px;
                flex-wrap: wrap;
                gap: 8px;
            }

            .instructor-mobile-specialties span {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 8px 10px;
                border-radius: 999px;
                background: #fff;
                color: #4d42dc;
                font-size: 13px;
                font-weight: 700;
            }

            .instructor-mobile-specialties i {
                color: #6958d6;
            }

            .instructor-mobile-view {
                display: none;
                justify-content: center;
                align-items: center;
                gap: 7px;
                margin-top: 14px;
                padding: 0;
                border: 0;
                background: transparent;
                color: #4d42dc;
                font-size: 14px;
                font-weight: 800;
                cursor: pointer;
            }

            .instructor-mobile-card[open] .instructor-mobile-view {
                display: flex;
            }
        }
    </style>
    <!-- instructor-area-end -->
@endsection
