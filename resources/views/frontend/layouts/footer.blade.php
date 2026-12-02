@php
    $footerSetting = \FooterSetting();
    $footer_menu_one = menu_get_by_slug('footer-col-one');
    $footer_menu_two = menu_get_by_slug('footer-col-two-1PiTN');
    $footer_menu_three = menu_get_by_slug('footer-col-three');
    $footerContact = $contact ?? \Modules\Frontend\app\Models\ContactSection::first();
    $hasOverlappingFooter = Route::is('home') && in_array(
        Cache::get('setting')?->site_theme,
        [\App\Enums\ThemeList::ONLINE->value, \App\Enums\ThemeList::KITCHEN->value],
        true
    );
@endphp

<style>
    .footer__social-modern {
        gap: 10px !important;
    }

    .footer__social-modern li a {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 6px 16px rgba(4, 17, 51, 0.18);
        transition: transform 0.25s ease, background-color 0.25s ease,
            border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .footer__social-modern li a img {
        width: 18px !important;
        height: 18px !important;
        object-fit: contain;
    }

    .footer__social-modern li a:hover,
    .footer__social-modern li a:focus-visible {
        transform: translateY(-3px);
        border-color: rgba(255, 255, 255, 0.55);
        background: rgba(255, 255, 255, 0.18);
        box-shadow: 0 10px 22px rgba(4, 17, 51, 0.28);
        color: var(--tg-theme-secondary);
    }

    .footer__social-modern li a:focus-visible {
        outline: 2px solid rgba(255, 255, 255, 0.85);
        outline-offset: 3px;
    }
</style>

<footer
    class="footer__area {{ $hasOverlappingFooter ? 'footer__area-two' : '' }}">

    <div class="footer__top">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="footer__widget">
                        <div class="logo mb-35">
                            <a href="{{ route('home') }}"><img src="{{ !empty($footerSetting?->logo) ? asset($footerSetting?->logo) : asset($setting?->logo) }}" alt="img"></a>
                        </div>
                        <div class="footer__content">
                            <p>{{ $footerSetting?->footer_text }}</p>
                            <ul class="list-wrap">
                                <li>{{ $footerSetting?->address }}</li>
                                <li>{{ $footerSetting?->phone }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    @if(count($footer_menu_one->menuItems) > 0)
                    <div class="footer__widget">
                        <h4 class="footer__widget-title">{{ __('Useful Links') }}</h4>
                        <div class="footer__link">
                            <ul class="list-wrap">
                                @foreach ($footer_menu_one->menuItems as $footerMenuOne)
                                    <li><a href="{{ url($footerMenuOne?->link) }}">{{ $footerMenuOne?->translation_label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    @if(count($footer_menu_two->menuItems) > 0)
                    <div class="footer__widget">
                        <h4 class="footer__widget-title">{{ __('Our Company') }}</h4>
                        <div class="footer__link">
                            <ul class="list-wrap">
                                @foreach ($footer_menu_two->menuItems as $footerMenuTwo)
                                    <li><a href="{{ url($footerMenuTwo?->link) }}">{{ $footerMenuTwo?->translation_label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    @if ($footerContact?->map)
                    <div class="footer__widget">
                        <h4 class="footer__widget-title">{{ __('Our Location') }}</h4>
                        <div class="contact-map" style="height: 200px; margin-top: 0;">
                            <iframe src="{{ $footerContact->map }}" style="border:0; filter:none;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" title="{{ __('Our Location') }}"></iframe>
                        </div>
                        @php($socialLinks = getSocialLinks())
                        @if ($socialLinks->isNotEmpty())
                            <ul class="list-wrap footer__social footer__social-two footer__social-modern" style="margin-top: 18px; margin-bottom: 0;">
                                @foreach ($socialLinks as $socialLink)
                                    <li>
                                        <a href="{{ $socialLink->link }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('Social media link') }}">
                                            <img src="{{ asset($socialLink->icon) }}" alt="">
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="footer__bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <div class="copy-right-text">
                        @if(Cache::get('setting')->copyright_text)
                        <p>© {{ Cache::get('setting')->copyright_text }}</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="footer__bottom-menu">
                        <ul class="list-wrap">
                            @foreach ($footer_menu_three->menuItems as $footerMenuThree)
                                <li><a href="{{ url($footerMenuThree?->link) }}">{{ $footerMenuThree?->translation_label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
