@php
    $footerSetting = \FooterSetting();
    $footer_menu_one = menu_get_by_slug('footer-col-one');
    $footer_menu_two = menu_get_by_slug('footer-col-two-1PiTN');
    $footer_menu_three = menu_get_by_slug('footer-col-three');
    $footerContact = $contact ?? \Modules\Frontend\app\Models\ContactSection::first();
@endphp

<footer
    class="footer__area {{ Cache::get('setting')?->site_theme && Route::is('home') == 'theme-two' ? 'footer__area-two' : '' }}">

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
