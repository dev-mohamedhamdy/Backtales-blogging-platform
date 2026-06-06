<!-- =======================
Header START -->
<header class="navbar-light navbar-sticky header-static border-bottom navbar-dashboard">
    <!-- Logo Nav START -->
    <nav class="navbar navbar-expand-xl">
        <div class="container">
            <!-- Logo START -->
            <a class="navbar-brand me-3" @if (auth()->guard('admin')->user()?->can('owner.access')) href="{{ route('dashboard') }}" @endif
                @if (auth()->guard('admin')->user()?->can('admin.access')) href="{{ route('admin.list') }}" @endif
                @if (!auth()->guard('admin')->user()?->can('admin.access')) href="{{ route('post.list') }}" @endif>
                <img class="navbar-brand-item light-mode-item"
                    src="{{ $webSettings->logo ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo) : asset('assets/images/logo.png') }}"
                    alt="{{ __('dashboard/layout.header.logo') }}">
                <img class="navbar-brand-item dark-mode-item"
                    src="{{ $webSettings->logo_light ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo_light) : asset('assets/images/logo-light.png') }}"
                    alt="{{ __('dashboard/layout.header.logo') }}">
            </a>
            <!-- Logo END -->
            @if (Auth::guard('admin')->check() &&
                    auth()->guard('admin')->user()?->status == 'active' &&
                    auth()->guard('admin')->user()->role != 'request')
                <!-- Responsive navbar toggler -->
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                    aria-label="{{ __('dashboard/layout.header.toggle_navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Main navbar START -->
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    @if (!auth()->guard('admin')->user()->can('admin.access'))
                        <ul class="navbar-nav navbar-nav-scroll mx-auto">
                            <!-- Nav item 2 Post -->
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="{{ route('post.list') }}">{{ __('dashboard/layout.header.post_list') }}</a>
                            </li>
                            </li>
                            <!-- Nav item 2 Post -->
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="{{ route('categories') }}">{{ __('dashboard/layout.header.post_categories') }}</a>
                            </li>
                            </li>
                        </ul>
                    @endif

                    @if (auth()->guard('admin')->user()->can('admin.access'))
                        <ul class="navbar-nav navbar-nav-scroll mx-auto">
                            <!-- Nav item 1 Pages -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="pagesMenu"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                                        class="bi bi-shield-lock me-1"></i>{{ __('dashboard/layout.header.management') }}</a>
                                <ul class="dropdown-menu" aria-labelledby="pagesMenu">
                                    @if (auth()->guard('admin')->user()->can('owner.access'))
                                        <li> <a class="dropdown-item"
                                                href="{{ route('dashboard') }}">{{ __('dashboard/layout.header.dashboard') }}</a>
                                        </li>
                                    @endif
                                    <li> <a class="dropdown-item"
                                            href="{{ route('admin.list') }}">{{ __('dashboard/layout.header.admin_list') }}</a>
                                    </li>
                                    @if (auth()->guard('admin')->user()->can('owner.access'))
                                        <li> <a class="dropdown-item"
                                                href="{{ route('admin.requests') }}">{{ __('dashboard/layout.header.admins_requests') }}</a>
                                        </li>
                                    @endif
                                    <li> <a class="dropdown-item"
                                            href="{{ route('admin.add') }}">{{ __('dashboard/layout.header.add_new_admin') }}</a>
                                    </li>
                                </ul>
                            </li>


                            <!-- Nav item 2 Post -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="postMenu"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                                        class="bi bi-pencil me-1"></i>{{ __('dashboard/layout.header.posts') }}</a>
                                <ul class="dropdown-menu" aria-labelledby="postMenu">
                                    <!-- dropdown submenu -->
                                    <li> <a class="dropdown-item"
                                            href="{{ route('post.list') }}">{{ __('dashboard/layout.header.post_list') }}</a>
                                    </li>
                                    <li> <a class="dropdown-item"
                                            href="{{ route('post.add') }}">{{ __('dashboard/layout.header.create_post') }}</a>
                                    </li>
                                    <li> <a class="dropdown-item"
                                            href="{{ route('categories') }}">{{ __('dashboard/layout.header.post_categories') }}</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Nav item 4 Post -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="usersMenu"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                                        class="bi bi-people me-1"></i>{{ __('dashboard/layout.header.users') }}</a>
                                <ul class="dropdown-menu" aria-labelledby="usersMenu">
                                    <!-- dropdown submenu -->
                                    <li> <a class="dropdown-item"
                                            href="{{ route('users.list') }}">{{ __('dashboard/layout.header.user_list') }}</a>
                                    </li>
                                    <li> <a class="dropdown-item"
                                            href="{{ route('user.subscribers') }}">{{ __('dashboard/layout.header.email_subscribers') }}</a>
                                    </li>
                                </ul>
                            </li>
                            <!-- Nav item 5 Pages -->
                            @if (auth()->guard('admin')->user()->can('owner.access'))
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="pagesMenu"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                                            class="bi bi-globe2 me-1"></i>{{ __('dashboard/layout.header.website_pages') }}</a>
                                    <ul class="dropdown-menu" aria-labelledby="pagesMenu">
                                        <li> <a class="dropdown-item"
                                                href="{{ route('setting.home') }}">{{ __('dashboard/layout.header.home') }}</a>
                                        </li>
                                        <li> <a class="dropdown-item"
                                                href="{{ route('setting.contact') }}">{{ __('dashboard/layout.header.contact') }}</a>
                                        </li>
                                        <li> <a class="dropdown-item"
                                                href="{{ route('setting.about') }}">{{ __('dashboard/layout.header.about') }}</a>
                                        </li>
                                        <li> <a class="dropdown-item"
                                                href="{{ route('setting.web') }}">{{ __('dashboard/layout.header.website_info') }}</a>
                                        </li>
                                    </ul>
                                </li>
                            @endif
                        </ul>
                    @endif
                    <!-- Search dropdown START -->
                    <div class="nav my-3 my-xl-0 px-4 px-lg-1 flex-nowrap align-items-center">
                        <div class="nav-item w-100 position-relative">
                            <form class="position-relative" action="{{ route('search.result') }}" method="GET">
                                <input class="form-control pe-5 bg-transparent" type="search" name="search"
                                    autocomplete="off" placeholder="{{ __('dashboard/layout.header.search') }}"
                                    aria-label="{{ __('dashboard/layout.header.search') }}"
                                    data-route="{{ route('search.bar') }}" data-csrf="{{ csrf_token() }}"
                                    id="general-search" value="{{ $_GET['search'] ?? null }}">
                                <button
                                    class="btn bg-transparent border-0 py-0 position-absolute top-50 end-0 translate-middle-y search-btn"
                                    type="submit" disabled>
                                    <i class="fas fa-search fs-6"></i>
                                </button>
                                <ul class="list-group position-absolute w-100 mt-1 shadow-sm z-50 bg-blur">
                                    <li class="default-search-result d-none">
                                        <button type="submit" class="list-group-item list-group-item-action">
                                            <i class="bi bi-search"></i> <span
                                                class="default-result">{{ Str::limit(request()->get('search'), 21, ' ...') }}</span>
                                        </button>
                                    </li>
                                    <div class="search-results">
                                        {{-- ajax --}}
                                    </div>
                                </ul>
                            </form>

                        </div>

                    </div>
                    <!-- Search dropdown END -->
                </div>
                <!-- Main navbar END -->
            @endif
            <!-- Nav right START -->
            <div class="nav flex-nowrap align-items-center">
                @if (Auth::guard('admin')->check() &&
                        auth()->guard('admin')->user()?->status == 'active' &&
                        in_array(auth()->guard('admin')->user()->role, ['admin', 'owner']))
                    <!-- Notification dropdown START -->
                    <div class="nav-item ms-2 ms-md-3 dropdown notifications-body">
                        <!-- Notification button -->
                        <a class="btn btn-primary-soft btn-round mb-0" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                            <i class="bi bi-bell fa-fw"></i>
                        </a>
                        <!-- Notification dote -->
                        <span
                            class="notif-badge animation-blink notif-impty {{ $newNotificationsCount == 0 && $reportsCount == 0 ? 'd-none' : '' }}"></span>

                        <!-- Notification dropdown menu START -->
                        <div
                            class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-md p-0 shadow-lg border-0 notification-bar">
                            <div class="card bg-transparent">
                                <div
                                    class="card-header bg-transparent border-bottom p-3 d-flex justify-content-between align-items-center reports-container">
                                    <h6 class="m-0">{{ __('dashboard/layout.header.user_reports') }}
                                        <span
                                            class="{{ $reportsCount == 0 ? 'd-none' : '' }} badge bg-danger bg-opacity-10 text-danger ms-2 reports-count-nav">{{ $reportsCount }}</span>
                                    </h6>
                                    <a class="small"
                                        href="{{ route('reports') }}">{{ __('dashboard/layout.header.reports_management') }}</a>
                                </div>
                                <div
                                    class="card-header bg-transparent border-bottom p-3 d-flex justify-content-between align-items-center">
                                    <h6 class="m-0">{{ __('dashboard/layout.header.notifications') }}
                                        <input type="hidden" name="messages_count"
                                            value="{{ $allNotificationsCount }}">
                                        @if ($newNotificationsCount > 0)
                                            <span
                                                class="badge bg-danger bg-opacity-10 text-danger ms-2">{{ $newNotificationsCount > 99 ? '99+' : $newNotificationsCount }}
                                                {{ __('dashboard/layout.header.new') }}</span>
                                        @endif
                                    </h6>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-unstyled list-group-flush">
                                        @forelse ($latestNotifications as $notification)
                                            <!-- Notif item -->
                                            <li>
                                                <a href="{{ route('contact.inbox', $notification) }}"
                                                    class="list-group-item-action border-0 border-bottom d-flex p-3 notification-btn"
                                                    x-message-id="{{ $notification->id }}">
                                                    <div class="me-3">
                                                        <div class="avatar avatar-sm">
                                                            <img class="avatar-img rounded-circle"
                                                                src="{{ asset('assets/images/avatar/default/default-avatar.png') }}"
                                                                alt="{{ __('dashboard/layout.header.avatar') }}">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1">{{ $notification->subject }}</h6>
                                                        <span class="small">
                                                            <i class="bi bi-clock"></i>
                                                            {{ $notification->created_at->diffForHumans() }}
                                                        </span>
                                                    </div>
                                                </a>
                                            </li>
                                        @empty
                                            <!-- Empty State -->
                                            <li class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="bi bi-bell fs-3 d-block mb-2"></i>
                                                    <span>{{ __('dashboard/layout.header.no_notification') }}</span>
                                                </div>
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                                <!-- Button -->
                                <div
                                    class="card-footer bg-transparent border-0 py-3 text-center position-relative notif-impty">
                                    <a href="{{ route('contact.inbox') }}"
                                        class="stretched-link">{{ __('dashboard/layout.header.see_all_messages') }}</a>
                                </div>
                            </div>
                        </div>
                        <!-- Notification dropdown menu END -->
                    </div>
                    <!-- Notification dropdown END -->
                @endif
                <!-- Profile dropdown START -->
                <div class="nav-item ms-2 ms-md-3 dropdown d-flex" id="nav-admin-info">
                    <!-- Avatar -->
                    <button class="avatar avatar-sm p-0" id="profileDropdown" role="button"
                        data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img referrerpolicy="no-referrer"
                            src="{{ avatar_url(Auth::guard('admin')->user() ?? null, 'dashboard') }}"
                            class="rounded-circle avatar-img shadow"
                            alt="{{ __('dashboard/layout.header.avatar') }}">
                    </button>

                    <!-- Profile dropdown START -->
                    <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3"
                        aria-labelledby="profileDropdown">
                        <!-- Profile info -->
                        @if (Auth::guard('admin')->check())
                            @if (auth()->guard('admin')->user()?->status == 'active' && auth()->guard('admin')->user()->role != 'request')
                                <li class="px-3">
                                    <div class="d-flex align-items-center">
                                        <a href="{{ route('admin.profile') }}">
                                            <!-- Avatar -->
                                            <div class="avatar me-3">
                                                <img referrerpolicy="no-referrer"
                                                    src="{{ avatar_url(Auth::guard('admin')->user() ?? null, 'dashboard') }}"
                                                    class="rounded-circle avatar-img shadow"
                                                    alt="{{ __('dashboard/layout.header.avatar') }}">
                                            </div>
                                            <div>

                                                <a class="h6 mt-2 mt-sm-0"
                                                    href="{{ route('admin.profile') }}">{{ Auth::guard('admin')->user()->f_name . ' ' . Auth::guard('admin')->user()->l_name }}</a>
                                                <p class="small m-0">{{ Auth::guard('admin')->user()->email }}</p>
                                            </div>
                                        </a>
                                    </div>
                                    <hr>
                                </li>
                                <!-- Links -->
                                <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i
                                            class="bi bi-person fa-fw me-2"></i>{{ __('dashboard/layout.header.my_profile') }}</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admin.profile.settings') }}"><i
                                            class="bi bi-gear fa-fw me-2"></i>{{ __('dashboard/layout.header.account_settings') }}</a>
                                </li>
                            @endif

                            <li><a class="dropdown-item" href="{{ route('dashboard.help') }}"><i
                                        class="bi bi-info-circle fa-fw me-2"></i>{{ __('dashboard/layout.header.help') }}</a>
                            </li>
                            <li>
                                <form action="{{ route('signout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit"><i
                                            class="bi bi-power fa-fw me-2"></i>{{ __('dashboard/layout.header.sign_out') }}</button>
                                </form>
                            </li>
                        @endif

                        @if (!Auth::guard('admin')->check())
                            <li><a class="dropdown-item" href="{{ route('signin') }}"><i
                                        class="bi bi-box-arrow-in-right fa-fw me-2"></i>{{ __('dashboard/layout.header.sign_in') }}</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('signup') }}"><i
                                        class="bi bi-person-plus fa-fw me-2"></i>{{ __('dashboard/layout.header.sign_up') }}</a>
                            </li>
                        @endif

                        <li class="dropdown-divider mb-2"></li>
                        <li>
                            <div class="align-items-center text-center py-0">
                                <span class="me-3">{{ __('dashboard/layout.header.mode') }}</span>
                                <div class="btn-group theme-icon-active" role="group"
                                    aria-label="{{ __('dashboard/layout.header.theme_mode') }}">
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
                                                d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A.217.217 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a.145.145 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z" />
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

                <!-- Nav right END -->
            </div>
        </div>
    </nav>
    <!-- Logo Nav END -->
</header>

<!-- =======================
Header END -->
<!-- **************** MAIN CONTENT START **************** -->
