<section class="instructor__area instructor-premium">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-4">
                <div class="instructor__content-wrap">
                    <div class="section__title mb-15">
                        <span class="sub-title"><i class="fas fa-graduation-cap" aria-hidden="true"></i>{{ __('Skilled Instructors') }}</span>
                        @php
                            $instructorTitle = clean(processText($featuredInstructorSection?->translation_title));
                        @endphp
                        <h2 class="title">{!! str_replace('One Place', '<span>One Place</span>', $instructorTitle) !!}</h2>
                    </div>
                    <p>{!! clean(processText($featuredInstructorSection?->translation_sub_title)) !!}</p>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="instructor__item-wrap">
                    <div class="row">
                        @foreach ($selectedInstructors as $index => $instructor)
                            @if ($index < 4)
                                <div class="col-md-6">
                                    <div class="instructor__item">
                                        <div class="instructor__thumb">
                                            <a href="{{ route('instructor-details', $instructor->id) }}"><img
                                                    src="{{ asset($instructor->image) }}" alt="{{ $instructor->name }}"></a>
                                            <span class="instructor__verified" aria-label="Verified instructor">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        </div>
                                        <div class="instructor__content">
                                            <h2 class="title"><a
                                                    href="{{ route('instructor-details', $instructor->id) }}">{{ $instructor->name }}</a>
                                            </h2>
                                            <span class="designation">{{ $instructor->job_title }}</span>
                                            <p class="avg-rating">
                                                <i class="fas fa-star"></i>
                                                {{ number_format($instructor->avg_rating, 1) }} {{ __('Ratings') }}
                                            </p>
                                            <div class="instructor__social">
                                                <ul class="list-wrap">
                                                    @if ($instructor->facebook)
                                                        <li><a href="{{ $instructor->facebook }}" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                                    @endif
                                                    @if ($instructor->twitter)
                                                        <li><a href="{{ $instructor->twitter }}" aria-label="Twitter"><i class="fab fa-twitter"></i></a></li>
                                                    @endif
                                                    @if ($instructor->linkedin)
                                                        <li><a href="{{ $instructor->linkedin }}" aria-label="Linkedin"><i class="fab fa-linkedin"></i></a></li>
                                                    @endif
                                                    @if ($instructor->github)
                                                        <li><a href="{{ $instructor->github }}" aria-label="Github"><i class="fab fa-github"></i></a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="tg-button-wrap instructor__button-wrap">
                    <a href="{{ $featuredInstructorSection->button_url }}"
                        class="btn arrow-btn">{{ $featuredInstructorSection?->translation_button_text }} <img
                            src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="img"
                            class="injectable"></a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
    <style>
        .instructor-premium {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 92px 0 80px;
            background:
                radial-gradient(ellipse at 96% 2%, rgba(105, 88, 255, .10), transparent 22%),
                linear-gradient(115deg, #fff 8%, #fbfaff 55%, #fff 100%);
        }

        .instructor-premium::before,
        .instructor-premium::after {
            position: absolute;
            z-index: -1;
            content: "";
            pointer-events: none;
        }

        .instructor-premium::before {
            top: 40px;
            right: 44px;
            width: 140px;
            height: 62px;
            opacity: .56;
            background-image: radial-gradient(rgba(99, 82, 238, .38) 2px, transparent 2px);
            background-size: 16px 16px;
        }

        .instructor-premium::after {
            right: -210px;
            bottom: -255px;
            left: auto;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: rgba(99, 82, 238, .055);
            border: 90px solid rgba(99, 82, 238, .035);
            box-shadow: 0 0 0 80px rgba(99, 82, 238, .025);
        }

        .instructor-premium > .container {
            position: relative;
            z-index: 1;
        }

        .instructor-premium > .container::after {
            position: absolute;
            left: 28%;
            bottom: -22px;
            width: 75px;
            height: 54px;
            border-top: 3px solid rgba(133, 120, 255, .58);
            border-radius: 75% 0 0;
            content: "";
            transform: rotate(-12deg);
            pointer-events: none;
        }

        .instructor-premium > .container::before {
            position: absolute;
            left: calc(28% + 70px);
            bottom: 9px;
            width: 12px;
            height: 12px;
            border-top: 3px solid rgba(133, 120, 255, .58);
            border-right: 3px solid rgba(133, 120, 255, .58);
            content: "";
            transform: rotate(45deg);
            pointer-events: none;
        }

        .instructor-premium .instructor__content-wrap {
            width: 91%;
            animation: instructor-premium-enter .7s both;
        }

        .instructor-premium .section__title .sub-title {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            padding: 9px 18px 9px 12px;
            border-radius: 999px;
            background: #fff;
            box-shadow: 0 8px 22px rgba(87, 81, 225, .09);
            color: #5a54d8;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: .01em;
        }

        .instructor-premium .section__title .sub-title i {
            display: grid;
            width: 34px;
            height: 34px;
            margin: -5px 0 -5px -8px;
            place-items: center;
            border-radius: 50%;
            background: #e8e4ff;
            color: #6258ed;
            font-size: 16px;
        }

        .instructor-premium .section__title .title {
            max-width: 430px;
            margin: 0;
            font-size: clamp(38px, 3.15vw, 48px);
            line-height: 1.12;
            letter-spacing: -.025em;
        }

        .instructor-premium .section__title .title span {
            color: #6258ed;
            background: linear-gradient(#6258ed, #6258ed) 0 95% / 100% 4px no-repeat;
        }

        .instructor-premium .instructor__content-wrap > p {
            max-width: 420px;
            margin: 28px 0 28px;
            color: #666681;
            font-size: 18px;
            line-height: 1.55;
        }

        .instructor-premium .tg-button-wrap .btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 214px;
            justify-content: center;
            padding: 17px 24px;
            border-radius: 999px;
            background: linear-gradient(115deg, #5d58e9, #4b39d1);
            box-shadow: 0 12px 28px rgba(87, 81, 225, .27);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .instructor-premium .tg-button-wrap .btn:hover,
        .instructor-premium .tg-button-wrap .btn:focus-visible {
            transform: translateY(-3px);
            box-shadow: 0 16px 32px rgba(87, 81, 225, .32);
        }

        .instructor-premium .instructor__button-wrap {
            display: flex;
            justify-content: center;
            margin-top: 2px;
        }

        .instructor-premium .instructor__item {
            position: relative;
            display: flex;
            min-height: 204px;
            gap: 16px;
            margin-bottom: 28px;
            padding: 0 18px 0 0;
            overflow: hidden;
            border: 1px solid rgba(106, 96, 210, .13);
            border-radius: 27px;
            background: rgba(255, 255, 255, .9);
            box-shadow: 0 10px 28px rgba(45, 37, 132, .09);
            animation: instructor-premium-enter .7s both;
            transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
        }

        .instructor-premium .instructor__item::before {
            position: absolute;
            top: 0;
            right: 0;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: rgba(99, 82, 238, .045);
            content: "";
            transform: translate(45%, -55%);
            transition: transform .35s ease;
        }

        .instructor-premium .instructor__item:nth-child(2) {
            animation-delay: .1s;
        }

        .instructor-premium .instructor__item:nth-child(3) {
            animation-delay: .2s;
        }

        .instructor-premium .instructor__item:nth-child(4) {
            animation-delay: .3s;
        }

        .instructor-premium .instructor__thumb {
            width: 190px;
            height: 204px;
            flex: 0 0 190px;
            align-self: stretch;
            z-index: 1;
        }

        .instructor-premium .instructor__verified {
            position: absolute;
            top: 8px;
            right: 14px;
            display: grid;
            width: 28px;
            height: 28px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: #6258ed;
            color: #fff;
            font-size: 12px;
            box-shadow: 0 5px 13px rgba(87, 81, 225, .22);
            z-index: 3;
        }

        .instructor-premium .instructor__thumb::before {
            width: 190px;
            height: 204px;
            border-radius: 26px 26px 62px 62px;
            background: linear-gradient(145deg, #eef0ff, #e7e3ff);
            bottom: 0;
        }

        .instructor-premium .instructor__thumb a {
            display: block;
            width: 190px;
            height: 204px;
            overflow: hidden;
            border: 0;
            border-radius: 26px 26px 62px 62px;
            box-shadow: none;
        }

        .instructor-premium .instructor__thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .instructor-premium .instructor__content {
            position: relative;
            z-index: 1;
            min-width: 0;
            align-self: center;
            padding: 12px 0;
        }

        .instructor-premium .instructor__content .title {
            margin-bottom: 4px;
            font-size: 23px;
            line-height: 1.25;
        }

        .instructor-premium .instructor__content .title a {
            transition: color .2s ease;
        }

        .instructor-premium .instructor__content .designation {
            display: inline-block;
            margin-bottom: 10px;
            color: #6258ed;
            font-size: 15px;
            font-weight: 600;
        }

        .instructor-premium .instructor__content .avg-rating {
            margin-bottom: 12px;
        }

        .instructor-premium .instructor__social .list-wrap {
            justify-content: flex-start;
            gap: 9px;
        }

        .instructor-premium .instructor__social .list-wrap li a {
            width: 34px;
            height: 34px;
            border-color: rgba(87, 81, 225, .2);
            box-shadow: 0 3px 9px rgba(45, 37, 132, .1);
            transition: transform .2s ease, color .2s ease, background .2s ease;
        }

        .instructor-premium .instructor__social .list-wrap li a:hover,
        .instructor-premium .instructor__social .list-wrap li a:focus-visible {
            transform: translateY(-2px);
        }

        @media (hover: hover) {
            .instructor-premium .instructor__item:hover,
            .instructor-premium .instructor__item:focus-within {
                transform: translateY(-6px);
                border-color: rgba(87, 81, 225, .32);
                box-shadow: 0 18px 38px rgba(45, 37, 132, .15);
            }

            .instructor-premium .instructor__item:hover::before {
                transform: translate(25%, -35%);
            }

            .instructor-premium .instructor__item:hover .instructor__thumb img {
                transform: scale(1.06);
            }

            .instructor-premium .instructor__item:hover .instructor__content .title a {
                color: var(--tg-theme-primary);
            }
        }

        /* Keep every card the same layout: overrides theme's centered mobile rules */
        .instructor-premium .instructor__item {
            justify-content: flex-start;
            align-items: center;
            text-align: left;
            flex: 1 1 auto;
        }

        .instructor-premium .instructor__item-wrap .row > [class*="col-"] {
            display: flex;
            flex-direction: column;
        }

        .instructor-premium .instructor__thumb {
            margin: 0;
        }

        .instructor-premium .instructor__content {
            flex: 1 1 auto;
        }

        .instructor-premium .instructor__content .title a {
            display: -webkit-box;
            overflow: hidden;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .instructor-premium .instructor__content .designation {
            display: -webkit-box;
            overflow: hidden;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-height: 1.4;
        }

        .instructor-premium .instructor__content .avg-rating {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .instructor-premium .instructor__social .list-wrap {
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        /* Laptop / small desktop: list goes full width under the heading */
        @media (max-width: 1199.98px) {
            .instructor-premium .instructor__content-wrap {
                width: 100%;
                margin-bottom: 38px;
            }

            .instructor-premium .section__title .title,
            .instructor-premium .instructor__content-wrap > p {
                max-width: 640px;
            }
        }

        /* Tablet: two columns, compact horizontal cards */
        @media (max-width: 991.98px) {
            .instructor-premium .instructor__item {
                min-height: 0;
                gap: 16px;
                padding: 16px;
                border-radius: 22px;
            }

            .instructor-premium .instructor__thumb,
            .instructor-premium .instructor__thumb::before,
            .instructor-premium .instructor__thumb a {
                width: 104px;
                height: 104px;
            }

            .instructor-premium .instructor__thumb {
                flex: 0 0 104px;
                align-self: center;
            }

            .instructor-premium .instructor__thumb::before,
            .instructor-premium .instructor__thumb a {
                border-radius: 50%;
            }

            .instructor-premium .instructor__verified {
                top: 0;
                right: 0;
                width: 26px;
                height: 26px;
                border: 2px solid #fff;
                font-size: 11px;
            }

            .instructor-premium .instructor__content {
                padding: 0;
            }

            .instructor-premium .instructor__content .title {
                font-size: 19px;
            }

            .instructor-premium .instructor__content .designation {
                margin-bottom: 6px;
                font-size: 14px;
            }

            .instructor-premium .instructor__content .avg-rating {
                margin-bottom: 8px;
                font-size: 14px;
            }

            .instructor-premium .instructor__social .list-wrap li a {
                width: 31px;
                height: 31px;
                font-size: 14px;
            }
        }

        @media (max-width: 767.98px) {
            .instructor-premium {
                padding: 72px 0 50px;
            }

            .instructor-premium .instructor__item {
                margin-bottom: 18px;
            }
        }

        /* Mobile: single column */
        @media (max-width: 575.98px) {
            .instructor-premium {
                padding: 60px 0 40px;
            }

            .instructor-premium .instructor__content-wrap {
                margin-bottom: 28px;
            }

            .instructor-premium .section__title .sub-title {
                margin-bottom: 16px;
                font-size: 14px;
            }

            .instructor-premium .section__title .title {
                font-size: clamp(28px, 8vw, 36px);
            }

            .instructor-premium .instructor__content-wrap > p {
                margin: 18px 0 22px;
                font-size: 16px;
            }

            .instructor-premium .tg-button-wrap .btn {
                min-width: 0;
                padding: 14px 22px;
            }

            .instructor-premium .instructor__button-wrap {
                margin-top: 4px;
            }

            .instructor-premium .instructor__item {
                gap: 14px;
                padding: 14px;
                border-radius: 18px;
            }

            .instructor-premium .instructor__thumb,
            .instructor-premium .instructor__thumb::before,
            .instructor-premium .instructor__thumb a {
                width: 84px;
                height: 84px;
            }

            .instructor-premium .instructor__thumb {
                flex-basis: 84px;
            }

            .instructor-premium .instructor__verified {
                width: 24px;
                height: 24px;
                font-size: 10px;
            }

            .instructor-premium .instructor__content .title {
                font-size: 17px;
            }

            .instructor-premium .instructor__content .designation {
                font-size: 13px;
            }

            .instructor-premium .instructor__content .avg-rating {
                font-size: 13px;
            }
        }

        /* Very small phones */
        @media (max-width: 359.98px) {
            .instructor-premium .instructor__item {
                gap: 12px;
                padding: 12px;
            }

            .instructor-premium .instructor__thumb,
            .instructor-premium .instructor__thumb::before,
            .instructor-premium .instructor__thumb a {
                width: 70px;
                height: 70px;
            }

            .instructor-premium .instructor__thumb {
                flex-basis: 70px;
            }

            .instructor-premium .instructor__verified {
                width: 22px;
                height: 22px;
            }

            .instructor-premium .instructor__content .title {
                font-size: 16px;
            }
        }

        @keyframes instructor-premium-enter {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .instructor-premium *,
            .instructor-premium *::before,
            .instructor-premium *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
@endpush
