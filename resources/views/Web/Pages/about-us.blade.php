@extends('Web.layout')
@section('title', __('web/pages.about-us.page_title') . ' | ' . config('app.name'))
@section('description', __('web/pages.about-us.page_description', ['app_name' => config('app.name')]))
@section('author', config('app.name'))

@section('og-title', __('web/pages.about-us.page_title') . ' | ' . config('app.name'))
@section('og-description', __('web/pages.about-us.og_description', ['app_name' => config('app.name')]))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.about-us.page_title') . ' | ' . config('app.name'))
@section('twitter-description', __('web/pages.about-us.og_description', ['app_name' => config('app.name')]))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- ======================= Inner intro START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="card bg-dark-overlay-4 overflow-hidden card-bg-scale h-400 text-center"
                            style="background-image:url({{ asset('assets/images/blog/16by9/09.jpg') }}); background-position: center left; background-size: cover;">
                            <!-- Card Image overlay -->
                            <div class="card-img-overlay d-flex align-items-center p-3 p-sm-4">
                                <div class="w-100 my-auto">
                                    <h1 class="text-white display-4">{{ __('web/pages.about-us.header_title') }}</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Inner intro END -->

        <!-- ======================= About START -->
        <section class="pt-4 pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 mx-auto">
                        <div class="parahraph ql-editor post-content">
                            {!! $aboutSetting->story !!}
                        </div>

                        <!-- Team START -->
                        @if (count($adminsTeam) > 0)    
                        <h3 class="mb-3 mt-5">{{ __('web/pages.about-us.our_team') }}</h3>
                        <div class="row g-4">
                            <div class="tiny-slider arrow-hover arrow-dark arrow-blur arrow-round">
                                <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="24"
                                    data-arrow="false" data-dots="false" data-items-xl="4" data-items-lg="4"
                                    data-items-md="3" data-items-sm="2" data-items-xs="1">

                                    @foreach ($adminsTeam as $admin)
                                        <!-- Team item-->
                                        <div class="col-sm-6 col-lg-3">
                                            <div class="text-center">
                                                <!-- Avatar img -->
                                                <div class="avatar avatar-xxl mb-2">
                                                    <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                                        src="{{ avatar_url($admin, 'dashboard') }}" alt="avatar">
                                                </div>
                                                <h5>{{ $admin->f_name . ' ' . $admin->l_name }}</h5>
                                                <p class="m-0">
                                                    @switch($admin->role)
                                                        @case('owner')
                                                            {{ __('web/pages.about-us.role_owner') }}
                                                        @break

                                                        @case('admin')
                                                        @case('writer')
                                                            {{ __('web/pages.about-us.role_staff', ['role' => __('web/pages.about-us.'.$admin->role)]) }}
                                                        @break

                                                        @default
                                                            {{ __('web/pages.about-us.role_requested') }}
                                                    @endswitch
                                                </p>
                                                <ul class="nav justify-content-center">
                                                    @if ($admin->profile->facebook_url)
                                                        <li class="nav-item">
                                                            <a class="nav-link px-2 fs-5" target="_blank"
                                                                href="{{ $admin->profile->facebook_url }}">
                                                                <i class="bi bi-facebook"></i>
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if ($admin->profile->twitter_url)
                                                        <li class="nav-item">
                                                            <a class="nav-link px-2 fs-5" target="_blank"
                                                                href="{{ $admin->profile->twitter_url }}">
                                                                <i class="bi bi-twitter"></i>
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if ($admin->profile->linkedin_url)
                                                        <li class="nav-item">
                                                            <a class="nav-link px-2 fs-5" target="_blank"
                                                                href="{{ $admin->profile->linkedin_url }}">
                                                                <i class="bi bi-linkedin"></i>
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        @endif
                    </div> <!-- Col END -->
                </div>
            </div>
        </section>
        <!-- ======================= About END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="{{ asset('assets/vendor/sticky-js/sticky.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.js') }}"></script>
    @if (request()->segment(1) == 'en')
        <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider.js') }}"></script>
    @else
        <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider-rtl.js') }}"></script>
    @endif
@endsection
@endsection