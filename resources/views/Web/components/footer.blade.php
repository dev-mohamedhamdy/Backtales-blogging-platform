<!-- =======================
Footer START -->
<footer class="pb-0">
    <div class="container">
        <hr>
        <!-- Widgets START -->
        <div class="row pt-5 d-flex justify-content-between">
            <!-- Footer Widget -->
            <div class="col-md-6 col-lg-4 mb-4 d-flex flex-column">
                <div>
                    <img class="light-mode-item w-75"
                        src="{{ $webSettings->logo ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo) : asset('assets/images/logo.png') }}"
                        alt="{{ __('dashboard/layout.header.logo') }}" alt="logo">
                    <img class="dark-mode-item w-75"
                        src="{{ $webSettings->logo_light ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo_light) : asset('assets/images/logo-light.png') }}"
                        alt="{{ __('dashboard/layout.header.logo') }}" alt="logo">
                </div>
                <p class="mt-3">{{ $webSettings->footer_description }}</p>
                <div class="text-center text-lg-start mt-auto">
                    ©{{ now()->year }}
                    <a href="{{ route('home') }}" class="text-reset btn-link">
                        {{ $webSettings->copyright_text }}
                    </a>. {{ __('dashboard/layout.footer.all_rights_reserved') }}
                </div>
            </div>

            <!-- Footer Widget -->
            <div class="col-md-6 col-lg-3 mb-4">
                <h5 class="mb-4">{{ __('web/layout.footer.navigation') }}</h5>
                @php
                    $half = ceil($categories->count() / 2);
                @endphp

                <div class="row">
                    <div class="col-6">
                        <ul class="nav flex-column">
                            @foreach ($categories as $category)
                                @if ($loop->index == $half)
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="nav flex-column">
                            @endif

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('categories.page', $category) }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Footer Widget -->
            <div class="col-sm-6 col-lg-3 mb-4">
                <h5 class="mb-4">{{ __('web/layout.footer.browse_by_tag') }}</h5>
                @php
                    $bg_tag = [
                        'btn-primary-soft',
                        'btn-warning-soft',
                        'btn-danger-soft',
                        'btn-info-soft',
                        'btn-primary-soft',
                        'btn-warning-soft',
                        'btn-success-soft',
                        'btn-danger-soft',
                        'btn-info-soft',
                    ];
                @endphp
                <ul class="list-inline">
                    @foreach ($tags as $tag)
                        <li class="list-inline-item"><a href="{{ route('tag.page', $tag) }}"
                                class="btn btn-sm {{ $bg_tag[$loop->index] }}">{{ ucfirst($tag->name) }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Footer Widget -->
            <div class="col-sm-6 col-lg-2 mb-4">
                <h5 class="mb-4">{{ __('web/layout.footer.our_social_handles') }}</h5>
                <ul class="nav flex-column">
                    @if ($webSettings->is_linkedin)
                        <li class="nav-item"><a class="nav-link" href="{{ $webSettings->linkedin_url }}"
                                target="_blank"><i
                                    class="fab fa-linkedin fa-fw me-2 text-linkedin"></i>{{ __('web/layout.footer.linkedin') }}</a>
                        </li>
                    @endif
                    @if ($webSettings->is_facebook)
                        <li class="nav-item"><a class="nav-link pt-0" href="{{ $webSettings->facebook_url }}"
                                target="_blank"><i
                                    class="fab fa-facebook-square fa-fw me-2 text-facebook"></i>{{ __('web/layout.footer.facebook') }}</a>
                        </li>
                    @endif
                    @if ($webSettings->is_twitter)
                        <li class="nav-item"><a class="nav-link" href="{{ $webSettings->twitter_url }}"
                                target="_blank"><i
                                    class="fab fa-twitter-square fa-fw me-2 text-twitter"></i>{{ __('web/layout.footer.twitter') }}</a>
                        </li>
                    @endif
                    @if ($webSettings->is_youtube)
                        <li class="nav-item"><a class="nav-link" href="{{ $webSettings->youtube_url }}"
                                target="_blank"><i
                                    class="fab fa-youtube-square fa-fw me-2 text-youtube"></i>{{ __('web/layout.footer.youtube') }}</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <!-- Widgets END -->
    </div>
</footer>
<!-- =======================
Footer END -->
<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short"></i></div>
<meta name="_token" content="{{ csrf_token() }}">
<meta name="track_pages_view" content="{{ route('track.page.view') }}">
<meta name="page_key" content="{{ request()->path() }}">
<meta name="live_search" content="{{ route('live.search') }}">
