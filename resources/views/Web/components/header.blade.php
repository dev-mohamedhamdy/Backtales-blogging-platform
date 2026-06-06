@if (!Auth::user())
    <!-- Offcanvas START -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu">
        <div class="offcanvas-header justify-content-end">
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column pt-0">
            <div>
                <a href="{{ route('home') }}">
                    <img class="navbar-brand-item light-mode-item w-75"
                        src="{{ $webSettings->logo ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo) : asset('assets/images/logo.png') }}"
                        alt="{{ __('dashboard/layout.header.logo') }}">
                    <img class="navbar-brand-item dark-mode-item w-75"
                        src="{{ $webSettings->logo_light ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo_light) : asset('assets/images/logo-light.png') }}"
                        alt="{{ __('dashboard/layout.header.logo') }}">
                </a>
                <p class="mt-3">{{ __('web/layout.header.offcanvas_desc') }}</p>
                <!-- Nav START -->
                <ul class="nav d-block flex-column my-4">
                    <li class="nav-item h5">
                        <a class="nav-link" href="{{ route('user.signin') }}"><i class="bi bi-box-arrow-in-left"></i>
                            {{ __('web/layout.header.sign_in') }}</a>
                    </li>
                    <li class="nav-item h5">
                        <a class="nav-link" href="{{ route('user.signup') }}"><i class="bi bi-person-plus"></i>
                            {{ __('web/layout.header.sign_up') }}</a>
                    </li>
                    <li class="nav-item h5">
                        <a class="nav-link" href="{{ route('web.help') }}"><i
                                class="bi bi-info-circle fa-fw me-2"></i>{{ __('web/layout.header.help') }}</a>
                    </li>
                </ul>
                <!-- Nav END -->
            </div>
        </div>
    </div>
    <!-- Offcanvas END -->
@endif
<!-- ======================= Header START -->
<header class="navbar-light navbar-sticky header-static">
    <div class="navbar-top  d-flex ">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Top bar left -->
                <div class="d-flex align-items-center">
                    <div class="dropdown">
                        <a class="btn btn-outline btn-sm dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ request()->is('en/*') ? 'English' : 'العربيه' }}
                        </a>

                        <ul class="dropdown-menu">
                            @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                <li><a class="dropdown-item {{ request()->segment(1) == $localeCode ? 'disabled' : '' }}"
                                        hreflang="{{ $localeCode }}"
                                        href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">{{ $properties['native'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <!-- Top bar right -->
                <div class="d-flex align-items-center">
                    @if (!Auth::user())
                        <!-- Dark mode options START -->
                        <div class="nav-item dropdown mx-2">
                            <!-- Switch button -->
                            <button class="modeswitch" id="bd-theme" type="button" aria-expanded="false"
                                data-bs-toggle="dropdown" data-bs-display="static">
                                <svg class="theme-icon-active">
                                    <use href="#"></use>
                                </svg>
                            </button>
                            <!-- Dropdown items -->
                            <ul class="dropdown-menu min-w-auto dropdown-menu-end" aria-labelledby="bd-theme">
                                <li class="mb-1">
                                    <button type="button" class="dropdown-item d-flex align-items-center"
                                        data-bs-theme-value="light">
                                        <svg width="16" height="16" fill="currentColor"
                                            class="bi bi-brightness-high-fill fa-fw mode-switch me-1"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M12 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z" />
                                            <use href="#"></use>
                                        </svg>{{ __('web/layout.header.mode_light') }}
                                    </button>
                                </li>
                                <li class="mb-1">
                                    <button type="button" class="dropdown-item d-flex align-items-center"
                                        data-bs-theme-value="dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-moon-stars-fill fa-fw mode-switch me-1"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z" />
                                            <path
                                                d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z" />
                                            <use href="#"></use>
                                        </svg>{{ __('web/layout.header.mode_dark') }}
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <!-- Dark mode options END -->
                    @endif

                    <ul class="nav d-none d-md-flex">
                        <li class="nav-item">
                            @if ($webSettings->is_facebook)
                                <a class="nav-link px-2 fs-5" href="{{ $webSettings->facebook_url }}"
                                    target="_blank"><i class="fab fa-facebook-square"></i></a>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if ($webSettings->is_twitter)
                                <a class="nav-link px-2 fs-5" href="{{ $webSettings->twitter_url }}" target="_blank"><i
                                        class="fab fa-twitter-square"></i></a>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if ($webSettings->is_linkedin)
                                <a class="nav-link px-2 fs-5" href="{{ $webSettings->linkedin_url }}"
                                    target="_blank"><i class="fab fa-linkedin"></i></a>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if ($webSettings->is_youtube)
                                <a class="nav-link px-2 fs-5" href="{{ $webSettings->youtube_url }}" target="_blank"><i
                                        class="fab fa-youtube-square"></i></a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Divider -->
    <div class="border-bottom border-2 border-primary opacity-1 container-fluid"></div>
    <!-- Logo Nav START -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Logo START -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <img class="navbar-brand-item light-mode-item"
                    src="{{ $webSettings->logo ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo) : asset('assets/images/logo.png') }}"
                    alt="{{ __('dashboard/layout.header.logo') }}" alt="logo" />
                <img class="navbar-brand-item dark-mode-item"
                    src="{{ $webSettings->logo_light ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo_light) : asset('assets/images/logo-light.png') }}"
                    alt="{{ __('dashboard/layout.header.logo') }}" alt="logo" />
            </a>
            <!-- Logo END -->

            <!-- Responsive navbar toggler -->
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Main navbar START -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <!-- Nav Search START -->
                <div class="nav mt-3 mt-lg-0 px-0 flex-nowrap align-items-center">
                    <div class="nav-item w-100" style="position: relative">
                        <form class="rounded position-relative" action="{{ route('search.page') }}" method="GET">
                            <input class="form-control pe-5 bg-light" type="search" name="q"
                                placeholder="{{ __('web/layout.header.search_placeholder') }}" aria-label="Search"
                                autocomplete="off" value="{{ request()->get('q') }}" />
                            <button
                                class="btn search-btn bg-transparent border-0 px-2 py-0 position-absolute top-50 end-0 translate-middle-y"
                                type="submit" disabled>
                                <i class="bi bi-search fs-5"> </i>
                            </button>
                            <ul class="dropdown-menu web-search-bar">
                                <li><button class="dropdown-item default-result" type="submit"></button></li>
                                <div class="all-results">

                                </div>
                            </ul>
                        </form>
                    </div>
                </div>
                <!-- Nav Search END -->
                <ul class="navbar-nav navbar-nav-scroll ms-auto">
                    <!-- Nav item 1 Demos -->
                    <li class="nav-item dropdown">
                        <a class="nav-link {{ request()->is('*/home') ? 'active disabled' : '' }}"
                            href="{{ route('home') }}">{{ __('web/layout.header.nav_home') }}</a>
                    </li>

                    <!-- Nav item 2 Post -->
                    <li class="nav-item dropdown dropdown-fullwidth">
                        <a class="nav-link {{ request()->is('*/categories') || request()->is('*/categories/*') ? 'active disabled' : '' }}"
                            href="{{ route('categories.page') }}">{{ __('web/layout.header.nav_categories') }}</a>
                    </li>

                    <!-- Nav item 3 Mega menu -->
                    <li class="nav-item dropdown dropdown-fullwidth">
                        <a class="nav-link {{ request()->is('*/contact') ? 'active disabled' : '' }}"
                            href="{{ route('contact.page') }}">{{ __('web/layout.header.nav_contact') }}</a>
                    </li>
                    <!-- Nav item 4 Mega menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link {{ request()->is('*/about') ? 'active disabled' : '' }}"
                            href="{{ route('about.page') }}">{{ __('web/layout.header.nav_about') }}</a>
                    </li>
                </ul>
            </div>
            @if (!Auth::check())
                <!-- Main navbar END -->
                <div class="nav-item ms-lg-4 ms-md-3 ms-sm-3 ms-3">
                    <a class="nav-link p-0" data-bs-toggle="offcanvas" href="#offcanvasMenu" role="button"
                        aria-controls="offcanvasMenu">
                        <i class="bi bi-person" data-bs-target="#offcanvasMenu" style="font-size: 25px;"> </i>
                    </a>
                </div>
            @endif
            <!-- Dark mode options END -->
            @if (Auth::check())
                <!-- Profile dropdown START -->
                <div class="nav-item ms-lg-4 ms-sm-3 ms-3 dropdown" id="nav-admin-info">
                    <!-- Avatar -->
                    <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button"
                        data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                            src="{{ avatar_url(Auth::user(), 'web') }}" alt="avatar">
                    </a>

                    <!-- Profile dropdown START -->
                    <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3"
                        aria-labelledby="profileDropdown">
                        <!-- Profile info -->
                        <li class="px-3">
                            <div class="d-flex align-items-center">
                                <!-- Avatar -->
                                <div class="avatar me-3">
                                    <img class="avatar-img rounded-circle shadow" referrerpolicy="no-referrer"
                                        src="{{ avatar_url(Auth::user(), 'web') }}" alt="avatar">
                                </div>
                                <div>
                                    <a class="h6 mt-2 mt-sm-0" href="{{ route('user.profile') }}">
                                        {{ Auth::user()->f_name . ' ' . Auth::user()->l_name }}</a>
                                    @if (Auth::user()->email)
                                        <p class="small m-0">{{ Auth::user()->email }}</p>
                                    @endif
                                </div>
                            </div>
                            <hr>
                        </li>
                        <!-- Links -->
                        <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i
                                    class="bi bi-person fa-fw me-2"></i>{{ __('web/layout.header.my_profile') }}</a>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('user.settings') }}"><i
                                    class="bi bi-gear fa-fw me-2"></i>{{ __('web/layout.header.account_settings') }}</a>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('web.help') }}"><i
                                    class="bi bi-info-circle fa-fw me-2"></i>{{ __('web/layout.header.help') }}</a>
                        </li>
                        <li>
                            <form action="{{ route('user.signout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item" type="submit"><i
                                        class="bi bi-power fa-fw me-2"></i>{{ __('web/layout.header.sign_out') }}</button>
                            </form>
                            <a class="dropdown-item" href="#"></a>
                        </li>
                        <li class="dropdown-divider mb-2"></li>
                        <li>
                            <div class="align-items-center text-center py-0">
                                <span class="me-3">{{ __('web/layout.header.mode') }}:</span>
                                <div class="btn-group theme-icon-active" role="group"
                                    aria-label="Default button group">
                                    <button type="button" class="btn btn-light btn-sm mb-0"
                                        data-bs-theme-value="light">
                                        <svg width="16" height="16" fill="currentColor"
                                            class="bi bi-brightness-high-fill fa-fw mode-switch" viewBox="0 0 16 16">
                                            <path
                                                d="M12 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z" />
                                            <use href="#"></use>
                                        </svg>
                                    </button>
                                    <button type="button" class="btn btn-light btn-sm mb-0"
                                        data-bs-theme-value="dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-moon-stars-fill fa-fw mode-switch"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z" />
                                            <path
                                                d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z" />
                                            <use href="#"></use>
                                        </svg>
                                    </button>
                                    <button type="button" class="btn btn-light btn-sm mb-0 active"
                                        data-bs-theme-value="auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-circle-half fa-fw mode-switch"
                                            viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z" />
                                            <use href="#"></use>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <!-- Profile dropdown END -->
                </div>
                <!-- Profile dropdown END -->
            @endif
        </div>
    </nav>
    <!-- Logo Nav END -->

</header>
@if (Auth::user() && is_null(Auth::user()->email_verified_at) && !request()->is('*/user/email/verification'))
    <div class="alert alert-warning alert-dismissible fade show w-100" role="alert"
        style="position: absolute; top:131px; z-index:1111;">
        <strong>{{ __('web/layout.header.attention') }}:</strong> {{ __('web/layout.header.inactive_account_msg') }}
        <a href="{{ route('user.verification.notice') }}"
            class="d-inline text-dark text-decoration-underline">{{ __('web/layout.header.verify_email_link') }}</a>
        {{ __('web/layout.header.to_continue') }}.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<!-- ======================= Header END -->
