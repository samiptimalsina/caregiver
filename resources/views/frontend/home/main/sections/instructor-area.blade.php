<section class="instructor__area instructor-premium">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-4">
                <div class="instructor__content-wrap">
                    <div class="section__title mb-15">
                        <span class="sub-title">{{ __('Skilled Introduce') }}</span>
                        <h2 class="title">{!! clean(processText($featuredInstructorSection?->translation_title)) !!}</h2>
                    </div>
                    <p>{!! clean(processText($featuredInstructorSection?->translation_sub_title)) !!}</p>
                    <div class="tg-button-wrap">
                        <a href="{{ $featuredInstructorSection->button_url }}"
                            class="btn arrow-btn">{{ $featuredInstructorSection?->translation_button_text }} <img
                                src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="img"
                                class="injectable"></a>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="instructor__item-wrap">
                    <div class="row">
                        @foreach ($selectedInstructors as $index => $instructor)
                            @if ($index < 4)
                                <div class="col-sm-6">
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
            padding: 105px 0 90px;
            background:
                radial-gradient(ellipse at 92% 10%, rgba(105, 88, 255, .09), transparent 31%),
                linear-gradient(115deg, #fff 12%, #faf9ff 58%, #fff 100%);
        }

        .instructor-premium::before,
        .instructor-premium::after {
            position: absolute;
            z-index: -1;
            content: "";
            pointer-events: none;
        }

        .instructor-premium::before {
            top: 10%;
            right: 3%;
            width: 120px;
            height: 90px;
            opacity: .48;
            background-image: radial-gradient(rgba(99, 82, 238, .32) 2px, transparent 2px);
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
            width: 92%;
            animation: instructor-premium-enter .7s both;
        }

        .instructor-premium .section__title .sub-title {
            padding: 6px 17px;
            background: rgba(99, 82, 238, .11);
            font-weight: 700;
            letter-spacing: .01em;
        }

        .instructor-premium .section__title .title {
            max-width: 470px;
            font-size: clamp(32px, 3.2vw, 46px);
            line-height: 1.16;
            letter-spacing: -.04em;
        }

        .instructor-premium .instructor__content-wrap > p {
            max-width: 440px;
            margin: 20px 0 26px;
            color: #5d5c78;
            font-size: 17px;
            line-height: 1.65;
        }

        .instructor-premium .tg-button-wrap .btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            border-radius: 999px;
            background: linear-gradient(115deg, var(--tg-theme-primary), #4935d1);
            box-shadow: 0 12px 26px rgba(87, 81, 225, .24);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .instructor-premium .tg-button-wrap .btn:hover,
        .instructor-premium .tg-button-wrap .btn:focus-visible {
            transform: translateY(-3px);
            box-shadow: 0 16px 32px rgba(87, 81, 225, .32);
        }

        .instructor-premium .instructor__item {
            position: relative;
            display: flex;
            min-height: 210px;
            gap: 20px;
            margin-bottom: 24px;
            padding: 16px 20px 16px 16px;
            overflow: hidden;
            border: 1px solid rgba(106, 96, 210, .13);
            border-radius: 24px;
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
            width: 142px;
            z-index: 1;
        }

        .instructor-premium .instructor__verified {
            position: absolute;
            top: -2px;
            right: 3px;
            display: grid;
            width: 30px;
            height: 30px;
            place-items: center;
            border: 3px solid #fff;
            border-radius: 50%;
            background: #6258ed;
            color: #fff;
            font-size: 12px;
            box-shadow: 0 5px 13px rgba(87, 81, 225, .22);
            z-index: 3;
        }

        .instructor-premium .instructor__thumb::before {
            width: 138px;
            height: 138px;
            background: linear-gradient(145deg, #f1efff, #e4e0ff);
        }

        .instructor-premium .instructor__thumb a {
            display: block;
            width: 132px;
            height: 132px;
            overflow: hidden;
            border: 3px solid #fff;
            border-radius: 50%;
            box-shadow: 0 5px 16px rgba(87, 81, 225, .2);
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
        }

        .instructor-premium .instructor__content .title {
            margin-bottom: 7px;
            font-size: 21px;
            line-height: 1.25;
        }

        .instructor-premium .instructor__content .title a {
            transition: color .2s ease;
        }

        .instructor-premium .instructor__content .designation {
            display: inline-block;
            margin-bottom: 10px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(99, 82, 238, .1);
            font-size: 14px;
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

        @media (max-width: 1199.98px) {
            .instructor-premium .instructor__content-wrap {
                width: 100%;
                margin-bottom: 38px;
            }
        }

        @media (max-width: 767.98px) {
            .instructor-premium {
                padding: 76px 0 54px;
            }

            .instructor-premium .instructor__item {
                min-height: 184px;
                gap: 15px;
                padding: 18px 15px;
            }

            .instructor-premium .instructor__thumb {
                width: 104px;
                margin: 0;
            }

            .instructor-premium .instructor__thumb::before {
                width: 102px;
                height: 102px;
            }

            .instructor-premium .instructor__thumb a {
                width: 96px;
                height: 96px;
            }

            .instructor-premium .instructor__content .title {
                font-size: 18px;
            }

            .instructor-premium .instructor__social .list-wrap li a {
                width: 31px;
                height: 31px;
                font-size: 15px;
            }
        }

        @media (max-width: 575.98px) {
            .instructor-premium {
                padding: 64px 0 42px;
            }

            .instructor-premium .instructor__content-wrap {
                margin-bottom: 30px;
            }

            .instructor-premium .section__title .title {
                font-size: clamp(30px, 8vw, 38px);
            }

            .instructor-premium .instructor__content-wrap > p {
                font-size: 16px;
            }

            .instructor-premium .instructor__item {
                min-height: 0;
            }
        }

        @media (max-width: 359.98px) {
            .instructor-premium .instructor__item {
                gap: 12px;
                padding: 15px 12px;
            }

            .instructor-premium .instructor__thumb {
                width: 82px;
            }

            .instructor-premium .instructor__thumb::before {
                width: 80px;
                height: 80px;
            }

            .instructor-premium .instructor__thumb a {
                width: 76px;
                height: 76px;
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
