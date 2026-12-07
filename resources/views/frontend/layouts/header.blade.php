@php
    $nav_menu = menu_get_by_slug('nav-menu');
    $footerSetting = \FooterSetting();
@endphp
<style>
    .tgmenu__navbar-wrap > ul.navigation {
        column-gap: 8px;
        padding-right: 8px;
        padding-left: 8px;
    }

    .tgmenu__navbar-wrap > ul.navigation > li > a {
        transition: color 0.25s ease;
    }

    .tgmenu__navbar-wrap > ul.navigation > li > a::before {
        position: absolute;
        right: 12px;
        bottom: 26px;
        left: 12px;
        height: 2px;
        border-radius: 2px;
        background: linear-gradient(90deg, var(--tg-theme-primary), var(--tg-theme-secondary));
        box-shadow: 0 2px 8px color-mix(in srgb, var(--tg-theme-primary) 35%, transparent);
        content: "";
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.25s ease;
    }

    .tgmenu__navbar-wrap > ul.navigation > li:hover > a,
    .tgmenu__navbar-wrap > ul.navigation > li > a:focus-visible {
        color: var(--tg-theme-primary);
    }

    .tgmenu__navbar-wrap > ul.navigation > li:hover > a::before,
    .tgmenu__navbar-wrap > ul.navigation > li > a:focus-visible::before {
        transform: scaleX(1);
    }

    .header-apply-now {
        flex: 0 0 auto;
        gap: 10px;
        margin-inline-end: 18px;
        padding: 9px 12px;
        font-size: 16px;
        box-shadow: none;
    }

    .header-apply-now:hover,
    .header-apply-now:focus-visible {
        background: var(--tg-theme-primary);
        color: #fff;
    }

    .header-apply-now i {
        font-size: 18px;
    }

    .header-apply-now-mobile {
        justify-content: center;
        width: calc(100% - 40px);
        margin: 20px;
    }

    .tgmenu__search {
        flex: 0 1 clamp(200px, calc(20vw - 20px), 355px);
        min-width: 0;
    }

    .tgmenu__search-form {
        width: 100%;
        max-width: 100%;
    }

    @media (max-width: 1199.98px) {
        .tgmenu__search {
            flex-basis: clamp(220px, 34vw, 410px);
        }
    }

    @media (min-width: 1200px) and (max-width: 1399.98px) {
        .tgmenu__nav {
            flex-wrap: nowrap;
            gap: 8px;
        }

        .tgmenu__nav > .logo {
            flex: 0 0 auto;
        }

        .tgmenu__nav > .logo img {
            max-width: 140px;
        }

        .tgmenu__navbar-wrap {
            flex: 1 1 0;
            min-width: 0;
        }

        .tgmenu__navbar-wrap > ul.navigation {
            column-gap: 3px;
            flex-wrap: nowrap;
            margin: 0 4px;
        }

        .tgmenu__navbar-wrap ul {
            margin-left: 10px;
        }

        .tgmenu__navbar-wrap ul li a {
            padding-right: 5px;
            padding-left: 5px;
            font-size: 14px;
        }

        .tgmenu__search {
            flex: 0 1 190px;
            max-width: 190px;
            margin: 0 4px;
        }

        .header-apply-now {
            margin-inline-end: 0;
        }

        .tgmenu__action {
            flex: 0 0 auto;
            margin: 0;
        }
    }

    @media (min-width: 1200px) and (max-width: 1279.98px) {
        .tgmenu__navbar-wrap.d-xl-flex {
            display: none !important;
        }

        .tgmenu__nav {
            flex-wrap: nowrap;
            gap: 12px;
        }

        .tgmenu__nav > .logo {
            flex: 0 0 auto;
        }

        .tgmenu__nav > .logo img {
            max-width: 145px;
        }

        .tgmenu__search {
            flex: 0 1 190px;
            margin: 0 4px 0 auto;
        }

        .header-apply-now {
            display: none !important;
        }

        .tg-header__area .mobile-nav-toggler {
            display: block;
        }

        .tgmenu__action {
            flex: 0 0 auto;
            margin: 0;
        }
    }

    @media (min-width: 992px) and (max-width: 1279.98px) {
        .tg-header__top-info {
            flex-wrap: nowrap;
            gap: 6px 12px;
        }

        .tg-header__top-info li {
            font-size: 12px;
            white-space: nowrap;
        }

        .tg-header__top-right {
            gap: 8px 16px;
        }

        .tg-header__top-social {
            gap: 8px;
        }

        .tgmenu__nav {
            flex-wrap: nowrap;
            gap: 12px;
        }

        .tgmenu__nav > .logo {
            flex: 0 0 auto;
        }

        .tgmenu__nav > .logo img {
            max-width: 140px;
        }

        .tgmenu__search {
            flex: 0 1 clamp(220px, 28vw, 320px);
            margin: 0 4px 0 auto;
        }

        .tgmenu__search-form .input-grp {
            display: block;
        }

        .tgmenu__action {
            flex: 0 0 auto;
            margin: 0;
        }
    }

    @media (min-width: 768px) and (max-width: 1199.98px) {
        .tg-header__top-info {
            flex-wrap: nowrap;
            gap: 4px 8px;
        }

        .tg-header__top-info li {
            gap: 4px;
            font-size: 11px;
            white-space: nowrap;
        }

        .tg-header__top-info li img {
            width: 14px;
            height: 14px;
        }

        .tg-header__top-info li i {
            font-size: 14px;
        }

        .tg-header__top-phone-primary {
            display: none;
        }
    }

    @media (min-width: 1200px) {
        .tg-header__top-info {
            flex-wrap: nowrap;
            gap: 8px 18px;
        }

        .tg-header__top-info li {
            gap: 6px;
            font-size: 12px;
            white-space: nowrap;
        }

        .tg-header__top-info li img {
            width: 14px;
            height: 14px;
        }

        .tg-header__top-info li i {
            font-size: 14px;
        }

        .tg-header__top-phone-primary {
            display: none;
        }

        .tg-header__top-social {
            gap: 8px 10px;
        }

        .tg-header__top-social li {
            font-size: 13px;
        }

        .tg-header__top-social .header-social img {
            width: 11px;
        }
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .tgmenu__nav {
            flex-wrap: nowrap;
            gap: 12px;
        }

        .tgmenu__nav > .logo {
            flex: 0 0 auto;
        }

        .tgmenu__nav > .logo img {
            max-width: 135px;
        }

        .tgmenu__search {
            flex: 0 1 clamp(180px, 30vw, 250px);
            margin: 0 4px 0 auto;
        }

        .tgmenu__search-form .input-grp {
            display: block;
        }

        .tgmenu__action {
            flex: 0 0 auto;
            margin: 0;
        }
    }

    @media (max-width: 767.98px) {
        .tg-header__area,
        .tg-header__area.sticky-menu {
            padding: 12px 0;
        }

        .tgmenu__nav {
            flex-wrap: nowrap;
            justify-content: space-between;
            gap: 12px;
        }

        .tgmenu__nav > .logo {
            flex: 0 1 auto;
            min-width: 0;
        }

        .tgmenu__nav > .logo img {
            max-width: min(145px, 48vw);
            height: auto;
        }

        .tg-header__area .mobile-nav-toggler {
            flex: 0 0 auto;
            margin-left: auto;
            font-size: 28px;
        }
    }

    @media (max-width: 380px) {
        .tgmenu__nav {
            gap: 8px;
        }

        .tgmenu__nav > .logo img {
            max-width: 135px;
        }
    }
</style>
<!-- header-area -->
<header>
    @if ($setting?->header_topbar_status == 'active')
        <div class="tg-header__top">
            <div class="container custom-container xl_container">
                <div class="row">
                    <div class="col-lg-6">
                        <ul class="tg-header__top-info list-wrap">
                            @if ($setting?->site_address)
                                <li><img src="{{ asset('frontend/img/icons/map_marker.svg') }}" alt="Icon">
                                    <span>{{ $setting?->site_address }}</span>
                                </li>
                            @endif
                            @if ($setting?->site_email)
                                <li><img src="{{ asset('frontend/img/icons/envelope.svg') }}" alt="Icon"> <a
                                        href="mailto:{{ $setting?->site_email }}">{{ $setting?->site_email }}</a>
                                </li>
                            @endif
                            @if ($footerSetting?->phone)
                                @php
                                    $phoneNumbers = preg_split('/(?<=\d)\s+(?=\+\d)/', $footerSetting->phone, -1, PREG_SPLIT_NO_EMPTY);
                                @endphp
                                <li>
                                    <i class="fas fa-phone-alt" aria-hidden="true"></i>
                                    @foreach ($phoneNumbers as $phoneIndex => $phoneNumber)
                                        <span class="{{ count($phoneNumbers) > 1 && $phoneIndex === 0 ? 'tg-header__top-phone-primary' : '' }}"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneNumber) }}">{{ $phoneNumber }}</a>{{ $loop->last ? '' : ' ' }}</span>
                                    @endforeach
                                </li>
                            @endif
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="tg-header__top-right">
                            @if ($setting?->header_social_status == 'active')
                                <ul class="tg-header__top-social list-wrap">
                                    <li>{{ __('Follow Us On') }} :</li>
                                    @foreach (getSocialLinks() as $socialLink)
                                        <li class="header-social">
                                            <a href="{{ $socialLink->link }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('Social media link') }}">
                                                <img src="{{ asset($socialLink->icon) }}" alt="">
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <div class="header_language_area d-flex flex-wrap d-none d-xl-flex">

                                <ul>
                                    <li>
                                        @if (count(allLanguages()?->where('status', 1)) > 1)
                                            <form action="{{ route('set-language') }}" id="setLanguageHeader">
                                                <select name="code" class="select_js">
                                                    @forelse (allLanguages()?->where('status', 1) as $language)
                                                        <option value="{{ $language->code }}"
                                                            {{ getSessionLanguage() == $language->code ? 'selected' : '' }}>
                                                            {{ $language->name }}
                                                        </option>
                                                    @empty
                                                        <option value="en"
                                                            {{ getSessionLanguage() == 'en' ? 'selected' : '' }}>
                                                            {{ __('English') }}
                                                        </option>
                                                    @endforelse
                                                </select>
                                            </form>
                                        @endif
                                    </li>
                                    <li>
                                        @if (count(allCurrencies()?->where('status', 'active')) > 1)
                                            <form action="{{ route('set-currency') }}" class="set-currency-header"
                                                method="GET">
                                                <select name="currency" class="change-currency select_js">
                                                    @forelse (allCurrencies()?->where('status', 'active') as $currency)
                                                        <option value="{{ $currency->currency_code }}"
                                                            {{ getSessionCurrency() == $currency->currency_code ? 'selected' : '' }}>
                                                            {{ $currency->currency_name }}
                                                        </option>
                                                    @empty
                                                        <option value="USD"
                                                            {{ getSessionCurrency() == 'USD' ? 'selected' : '' }}>
                                                            {{ __('USD') }}
                                                        </option>
                                                    @endforelse
                                                </select>
                                            </form>
                                        @endif
                                    </li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div id="header-fixed-height"></div>
    <div id="sticky-header" class="tg-header__area">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="tgmenu__wrap">
                        <nav class="tgmenu__nav">
                            <div class="logo">
                                <a href="{{ route('home') }}"><img src="{{ asset($setting?->logo) }}"
                                        alt="Logo"></a>
                            </div>
                            <div class="tgmenu__navbar-wrap tgmenu__main-menu d-none d-xl-flex">
                                @if ($nav_menu)
                                    <ul class="navigation">
                                        @foreach ($nav_menu->menuItems as $menu)
                                            @if ($menu?->link == '/' && $setting?->show_all_homepage == 1)
                                                <li class="menu-item-has-children">
                                                    <a href="{{ url('/') }}"
                                                        title="">{{ __('Home') }}</a>
                                                    <ul class="sub-menu">
                                                        @foreach (App\Enums\ThemeList::cases() as $theme)
                                                            <li class=""><a
                                                                    href="{{ route('change-theme', $theme->value) }}"
                                                                    title="">{{ __($theme->value) }}</a></li>
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            @else
                                                <li
                                                    class="{{ $menu->children && count($menu->children) ? 'menu-item-has-children' : '' }}">
                                                    <a href="{{ $menu->children && count($menu->children) ? 'javascript:;' : url($menu?->link) }}"
                                                        title="">{{ $menu?->translation_label }}</a>
                                                    @if ($menu->children && count($menu->children))
                                                        <ul class="sub-menu">
                                                            @foreach ($menu?->children as $child)
                                                                <li class=""><a href="{{ url($child?->link) }}"
                                                                        title="">{{ $child?->translation_label }}</a></li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul><!-- /.menu -->
                                @endif

                            </div>
                            <a href="{{ route('register') }}" class="btn tg-svg header-apply-now d-none d-xl-flex">
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                                <span>{{ __('Apply Now') }}</span>
                            </a>
                            <div class="tgmenu__search d-none d-md-block">
                                <form action="{{ route('courses') }}" class="tgmenu__search-form">
                                    <div class="input-grp">
                                        <input type="text" placeholder="{{ __('Search For Course') }} . . ."
                                            name="search" value="{{ request('search') }}">
                                        <button type="submit" aria-label="Search"><i
                                                class="flaticon-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="tgmenu__action">
                                <ul class="list-wrap">
                                    <li class="mini-cart-icon">
                                        <a href="{{ route('cart') }}" class="cart-count">
                                            <img src="{{ asset('frontend/img/icons/cart.svg') }}" class="injectable"
                                                alt="img">
                                            <span class="mini-cart-count">
                                                @auth('web')
                                                    {{ userAuth()->cart_count }}
                                                @else
                                                    {{ Cart::content()->count() }}
                                                @endauth
                                            </span>
                                        </a>
                                    </li>
                                    <li class="mini-cart-icon user_icon">
                                        <a href="javascript:;" class="cart-count">
                                            <img src="{{ asset('frontend/img/icons/menu_user.svg') }}" alt="img">
                                        </a>
                                        <ul class="menu_user_list">
                                            @auth('admin')
                                                <li><a
                                                        href="{{ route('admin.dashboard') }}">{{ __('Admin Dashboard') }}</a>
                                                </li>
                                            @endauth
                                            @guest
                                                <li><a href="{{ route('login') }}">{{ __('Sign in') }}</a></li>
                                                <li><a href="{{ route('register') }}">{{ __('Sign Up') }}</a></li>
                                            @else
                                                @if (Auth::guard('web')->user())
                                                    @if (instructorStatus() == 'approved')
                                                        <li><a
                                                                href="{{ route('instructor.dashboard') }}">{{ __('Instructor Dashboard') }}</a>
                                                        </li>
                                                    @endif
                                                    <li><a
                                                            href="{{ route('student.dashboard') }}">{{ __('Student Dashboard') }}</a>
                                                    </li>
                                                    <li><a
                                                            href="{{ userAuth()->role == 'instructor' ? route('instructor.setting.index') : route('student.setting.index') }}">{{ __('Profile') }}</a>
                                                    </li>
                                                    <li><a
                                                            href="{{ userAuth()->role == 'instructor' ? route('instructor.courses.index') : route('student.enrolled-courses') }}">{{ __('Courses') }}</a>
                                                    </li>
                                                    <li><a href=""
                                                            class="text-danger logout-btn">{{ __('Logout') }}</a>
                                                    </li>
                                                @endif
                                            @endguest
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                            <div class="mobile-nav-toggler"><i class="tg-flaticon-menu-1"></i></div>
                        </nav>
                    </div>

                    <!-- Mobile Menu  -->
                    <div class="tgmobile__menu">
                        <nav class="tgmobile__menu-box">
                            <div class="close-btn"><i class="tg-flaticon-close-1"></i></div>
                            <div class="nav-logo">
                                <a href="{{ route('home') }}"><img src="{{ asset(Cache::get('setting')->logo) }}"
                                        alt="Logo"></a>
                            </div>

                            <div class="header_language_area d-flex flex-wrap">

                                <ul>
                                    <li>
                                        @if (count(allLanguages()?->where('status', 1)) > 1)
                                            <form action="{{ route('set-language') }}"
                                                class="change-language-header-mobile" method="GET">
                                                <select name="code" class="select_js set-language-header-mobile">
                                                    @forelse (allLanguages()?->where('status', 1) as $language)
                                                        <option value="{{ $language->code }}"
                                                            {{ getSessionLanguage() == $language->code ? 'selected' : '' }}>
                                                            {{ $language->name }}
                                                        </option>
                                                    @empty
                                                        <option value="en"
                                                            {{ getSessionLanguage() == 'en' ? 'selected' : '' }}>
                                                            {{ __('English') }}
                                                        </option>
                                                    @endforelse
                                                </select>
                                            </form>
                                        @endif
                                    </li>
                                    <li>
                                        @if (count(allCurrencies()?->where('status', 'active')) > 1)
                                            <form action="{{ route('set-currency') }}"
                                                class="change-currency-header-mobile" method="GET">
                                                <select name="currency" class="set-currency-header-mobile select_js">
                                                    @forelse (allCurrencies()?->where('status', 'active') as $currency)
                                                        <option value="{{ $currency->currency_code }}"
                                                            {{ getSessionCurrency() == $currency->currency_code ? 'selected' : '' }}>
                                                            {{ $currency->currency_name }}
                                                        </option>
                                                    @empty
                                                        <option value="USD"
                                                            {{ getSessionCurrency() == 'USD' ? 'selected' : '' }}>
                                                            {{ __('USD') }}
                                                        </option>
                                                    @endforelse
                                                </select>
                                            </form>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                            <ul class="mobile_menu_login d-flex flex-wrap">
                                @auth('admin')
                                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Admin Dashboard') }}</a></li>
                                @endauth
                                @guest
                                    <li><a href="{{ route('login') }}">{{ __('login') }}</a></li>
                                    <li><a href="{{ route('register') }}">{{ __('register') }}</a></li>
                                @endguest

                                @auth('web')
                                    @php
                                        $user = Auth::guard('web')->user();
                                        $dashboardRoute =
                                            $user->role == 'instructor' ? 'instructor.dashboard' : 'student.dashboard';
                                        $coursesRoute =
                                            $user->role == 'instructor'
                                                ? 'instructor.courses.index'
                                                : 'student.enrolled-courses';
                                    @endphp
                                    <li><a href="{{ route($dashboardRoute) }}">{{ __('Dashboard') }}</a></li>
                                    <li><a href="{{ route($coursesRoute) }}">{{ __('Courses') }}</a></li>
                                @endauth
                            </ul>

                            <div class="tgmobile__search">
                                <form action="{{ route('courses') }}">
                                    <input type="text" placeholder="{{ __('Search here') }}..." name="search">
                                    <button aria-label="Search"><i class="fas fa-search"></i></button>
                                </form>
                            </div>
                            <div class="tgmobile__menu-outer">
                                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                            </div>
                            <a href="{{ route('register') }}" class="btn tg-svg header-apply-now header-apply-now-mobile">
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                                <span>{{ __('Apply Now') }}</span>
                            </a>
                            <div class="social-links">
                                @if (count(getSocialLinks()) > 0)
                                    <ul class="list-wrap">
                                        @foreach (getSocialLinks() as $socialLink)
                                            <li>
                                                <a href="{{ $socialLink->link }}" target="_blank">
                                                    <img src="{{ asset($socialLink->icon) }}" alt="img">
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </nav>
                    </div>
                    <div class="tgmobile__menu-backdrop"></div>
                    <!-- End Mobile Menu -->

                    {{-- start admin logout form --}}
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    {{-- end admin logout form --}}
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header-area-end -->
