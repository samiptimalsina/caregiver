@php
    $footerSetting = \FooterSetting();
    $footer_menu_one = menu_get_by_slug('footer-col-one');
    $footer_menu_two = menu_get_by_slug('footer-col-two-1PiTN');
    $footer_menu_three = menu_get_by_slug('footer-col-three');
    $footerContact = $contact ?? \Modules\Frontend\app\Models\ContactSection::first();
    $socialLinks = getSocialLinks();
    $hasOverlappingFooter = Route::is('home') && in_array(
        Cache::get('setting')?->site_theme,
        [\App\Enums\ThemeList::ONLINE->value, \App\Enums\ThemeList::KITCHEN->value],
        true
    );
@endphp

<style>
    .footer__area .footer__top {
        padding: 60px 0 0px;
    }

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

    .footer-contact-strip {
        position: relative;
        overflow: hidden;
        padding: 18px 0;
        background: transparent;
    }

    .footer-contact-strip__grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: center;
    }

    .footer-contact-strip__item {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 0 24px;
        color: var(--tg-common-color-white, #fff);
    }

    .footer-contact-strip__item + .footer-contact-strip__item {
        border-left: 1px solid color-mix(in srgb, var(--tg-common-color-white, #fff) 8%, transparent);
    }

    .footer-contact-strip__icon {
        display: inline-flex;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--tg-theme-primary);
        color: var(--tg-common-color-white, #fff);
        font-size: 19px;
    }

    .footer-contact-strip__copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 4px;
    }

    .footer-contact-strip__label {
        color: color-mix(in srgb, var(--tg-common-color-white, #fff) 72%, transparent);
        font-size: 13px;
        line-height: 1.2;
    }

    .footer-contact-strip__value,
    .footer-contact-strip__value:hover {
        overflow-wrap: anywhere;
        color: var(--tg-common-color-white, #fff);
        font-size: 15px;
        font-weight: 500;
        line-height: 1.35;
    }

    @media (max-width: 991.98px) {
        .footer-contact-strip__grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .footer-contact-strip__item {
            padding: 0;
        }

        .footer-contact-strip__item + .footer-contact-strip__item {
            border-left: 0;
        }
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
                    @if ($footerContact?->map || $socialLinks->isNotEmpty())
                    <div class="footer__widget">
                        @if ($footerContact?->map)
                            <h4 class="footer__widget-title">{{ __('Our Location') }}</h4>
                            <div class="contact-map" style="height: 200px; margin-top: 0;">
                                <iframe src="{{ $footerContact->map }}" style="border:0; filter:none;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" title="{{ __('Our Location') }}"></iframe>
                            </div>
                        @endif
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
    @if ($footerSetting?->address || $setting?->site_email || $footerSetting?->phone)
        <div class="footer-contact-strip">
            <div class="container">
                <div class="footer-contact-strip__grid">
                    @if ($footerSetting?->address)
                        <div class="footer-contact-strip__item">
                            <span class="footer-contact-strip__icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                            <span class="footer-contact-strip__copy">
                                <span class="footer-contact-strip__label">{{ __('Visit Our Clinic') }}</span>
                                <span class="footer-contact-strip__value">{{ $footerSetting->address }}</span>
                            </span>
                        </div>
                    @endif
                    @if ($setting?->site_email)
                        <div class="footer-contact-strip__item">
                            <span class="footer-contact-strip__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                            <span class="footer-contact-strip__copy">
                                <span class="footer-contact-strip__label">{{ __('General Inquiries') }}</span>
                                <a class="footer-contact-strip__value" href="mailto:{{ $setting->site_email }}">{{ $setting->site_email }}</a>
                            </span>
                        </div>
                    @endif
                    @if ($footerSetting?->phone)
                        <div class="footer-contact-strip__item">
                            <span class="footer-contact-strip__icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
                            <span class="footer-contact-strip__copy">
                                <span class="footer-contact-strip__label">{{ __('Contact Us') }}</span>
                                <a class="footer-contact-strip__value" href="tel:{{ preg_replace('/[^0-9+]/', '', $footerSetting->phone) }}">{{ $footerSetting->phone }}</a>
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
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
