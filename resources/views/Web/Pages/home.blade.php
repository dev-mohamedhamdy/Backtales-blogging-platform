@extends('Web.layout')
@section('title', __('web/pages.home.page_title', ['app_name' => config('app.name')]))
@section('description', __('web/pages.home.page_description', ['app_name' => config('app.name')]))
@section('author', config('app.name'))

@section('og-title', __('web/pages.home.og_title', ['app_name' => config('app.name')]))
@section('og-description', __('web/pages.home.og_description', ['app_name' => config('app.name')]))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.home.og_title', ['app_name' => config('app.name')]))
@section('twitter-description', __('web/pages.home.og_description', ['app_name' => config('app.name')]))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        @php
            $categoriesLevels = categories_levels();
        @endphp
        <!-- =======================
            Main hero START -->
        <section class="p-0">
            <div class="container-fluid">
                <div class="row g-0">
                    <div class="col-xxl-10 mx-auto rounded-3 overflow-hidden">
                        @if (count($headerPosts) > 0)
                            <div class="tiny-slider arrow-hover arrow-blur arrow-round position-relative">
                                <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="2"
                                    data-arrow="false" data-dots="false" data-items="1">
                                    @foreach ($headerPosts as $post)
                                        <!-- Slide item -->
                                        <div class="card bg-dark-overlay-3 rounded-0 h-400 h-lg-500 h-xl-700 position-relative overflow-hidden"
                                            style="background-image:url({{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}); background-position: center left; background-size: cover;">
                                            <!-- Card Image overlay -->
                                            <div class="card-img-overlay rounded-0 d-flex align-items-center">
                                                <div class="container px-3 my-auto">
                                                    <div class="row">
                                                        <div class="col-lg-7">
                                                            <!-- Card category -->
                                                            @if (count($categoriesLevels) > 0)                                                                
                                                            <a href="{{ route('categories.page', $post->category) }}"
                                                                @class([
                                                                    'badge mb-2',
                                                                    'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                                                    'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                                                    'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                                                    'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                                                    'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                                                                ])><i
                                                                    class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                                                            @endif
                                                            <!-- Card title -->
                                                            <h2 class="text-white display-5"><a
                                                                    href="{{ route('post', $post) }}"
                                                                    class="btn-link text-reset fw-normal">{{ $post->title }}</a>
                                                            </h2>
                                                            <p class="text-white">{{ $post->description }}</p>
                                                            <!-- Card info -->
                                                            <ul
                                                                class="nav nav-divider text-white-force align-items-center d-none d-sm-inline-block">
                                                                <li class="nav-item">
                                                                    <div class="nav-link">
                                                                        <div
                                                                            class="d-flex align-items-center text-white position-relative">
                                                                            <div class="avatar avatar-sm">
                                                                                <img class="avatar-img rounded-circle"
                                                                                    referrerpolicy="no-referrer"
                                                                                    src="{{ avatar_url($post->admin, 'dashboard') }}"
                                                                                    alt="avatar">
                                                                            </div>
                                                                            <span class="ms-3">{{ __('web/pages.home.by') }} <a
                                                                                    href="{{ route('author', $post->admin) }}"
                                                                                    class="stretched-link text-reset btn-link">{{ $post->admin->f_name . ' ' . $post->admin->l_name }}</a></span>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    {{ request()->is('en/dashboard/*')
                                                                        ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                                                        : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') }}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <!-- Custom thumb END -->
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
            Main hero END -->
        @if ($homeSetting->is_latest_articles && count($latestPosts) > 0)
            <!-- =======================
            Latest articles START -->
            <section class="pt-4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Title -->
                            <div class="mb-4">
                                <h2 class="m-0"><i class="bi bi-megaphone"></i> {{ __('web/pages.home.latest_articles_title') }}</h2>
                                <p class="m-0">{{ __('web/pages.home.latest_articles_desc') }}</p>
                            </div>
                            <div class="tiny-slider arrow-hover arrow-blur arrow-dark arrow-round mt-3">
                                <div class="tiny-slider-inner" data-autoplay="false" data-hoverpause="true" data-gutter="24"
                                    data-arrow="true" data-dots="false" data-items-xl="4" data-items-lg="3"
                                    data-items-md="3" data-items-sm="2" data-items-xs="1">
                                    @foreach ($latestPosts as $post)
                                        <!-- Card item START -->
                                        <div class="card">
                                            <!-- Card img -->
                                            <div class="position-relative">
                                                <img class="card-img"
                                                    src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                                                    alt="Card image">
                                                <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                                    <!-- Card overlay bottom -->
                                                    <div class="w-100 mt-auto">
                                                        @if(count($categoriesLevels) > 0)
                                                        <a href="{{ route('categories.page', $post->category) }}"
                                                            @class([
                                                                'badge mb-2',
                                                                'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                                                'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                                                'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                                                'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                                                'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                                                                ])><i
                                                                class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body px-0 pt-3">
                                                <h5 class="card-title"><a href="{{ route('post', $post) }}"
                                                        class="btn-link text-reset fw-bold">{{ $post->title }}</a></h5>
                                                <!-- Card info -->
                                                <ul class="nav nav-divider align-items-center">
                                                    <li class="nav-item">
                                                        <div class="nav-link">
                                                            <div class="d-flex align-items-center position-relative">
                                                                <div class="avatar avatar-xs">
                                                                    <img class="avatar-img rounded-circle"
                                                                        referrerpolicy="no-referrer"
                                                                        src="{{ avatar_url($post->admin, 'dashboard') }}"
                                                                        alt="avatar">
                                                                </div>
                                                                <span class="ms-3">{{ __('web/pages.home.by') }} <a
                                                                        href="{{ route('author', $post->admin) }}"
                                                                        class="stretched-link text-reset btn-link">{{  Str::limit( $post->admin->f_name, 6, ' ..') }}
                                                                    </a></span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="nav-item">
                                                        {{ request()->is('en/dashboard/*')
                                                            ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                                            : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M') }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- Card item END -->
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- =======================
            Latest articles END -->
        @endif
        @if ($homeSetting->is_quote && $homeSetting->quote_image)
            <!-- =======================
            Quote of the day -->
            <section class="p-0">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="d-block card-img-flash">
                                <img src="{{ asset('storage/dashboard/assets/images/home-setting/' . $homeSetting->quote_image) }}"
                                    alt="quote_image">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- =======================
            Quote of the day -->
        @endif
        @if ($homeSetting->is_categorise && count($categories) > 0)
            <!-- =======================
            categories START -->
            <section class="p-0">
                <div class="container">
                    <div class="row g-0">
                        <div class="col-12 bg-light p-2 p-sm-4 rounded-3">
                            <!-- Title -->
                            <div class="d-sm-flex justify-content-between align-items-center mb-4">
                                <h2 class="m-0">{{ __('web/pages.home.explore_categories_title') }}</h2>
                                <a href="{{ route('categories') }}" class="text-body text-primary-hover"><u>{{ __('web/pages.home.view_all_categories') }}</u></a>
                            </div>
                            <!-- Slider -->
                            <div class="tiny-slider arrow-hover arrow-dark arrow-blur arrow-round">
                                <div class="tiny-slider-inner" data-autoplay="false" data-hoverpause="true"
                                    data-gutter="24" data-arrow="true" data-dots="false" data-items-xl="5"
                                    data-items-lg="4" data-items-md="3" data-items-sm="2" data-items-xs="2">
                                    @foreach ($categories as $category)
                                        <!-- Category item -->
                                        <div>
                                            <div class="card card-overlay-bottom card-img-scale">
                                                <img class="card-img"
                                                    src="{{ $category->name == 'other' ? asset('assets/images/default_other_image.jpg') : asset('storage/dashboard/assets/images/categories/' . $category->image) }}"
                                                    alt="card image">
                                                <div class="card-img-overlay d-flex px-3 px-sm-5">
                                                    <h5 class="mt-auto mx-auto">
                                                        <a href="{{ route('categories.page', $category) }}"
                                                            class="stretched-link btn-link fw-bold text-white">{{ $category->name }}</a>
                                                    </h5>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div> <!-- Slider END -->
                        </div>
                    </div>
                </div>
            </section>
            <!-- =======================
            categories END -->
        @endif
        @if ($homeSetting->is_week_top_highlights && count($weeklyTopPosts) > 0)
            <!-- =======================
            Top highlights START -->
            <section>
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <!-- Title -->
                            <div class="mb-4">
                                <h2 class="m-0"><i class="bi bi-bookmark-star me-2"></i>{{ __('web/pages.home.top_highlights_title') }}</h2>
                                <p class="m-0">{{ __('web/pages.home.top_highlights_desc') }}</p>
                            </div>
                            <div class="row gy-4">
                                <div class="col-lg-7">
                                    <div class="card card-overlay-bottom card-bg-scale h-400 h-lg-560"
                                        style="background-image:url({{ asset('storage/dashboard/assets/images/posts/' . $weeklyTopPosts[0]->image) }}); background-position: center left; background-size: cover;">
                                        <!-- Card Image overlay -->
                                        <div class="card-img-overlay d-flex align-items-center p-3 p-sm-5">
                                            <div class="w-100 mt-auto">
                                                <div class="col">
                                                    <!-- Card category -->
                                                    @if (count($categoriesLevels) > 0)
                                                    <a href="{{ route('categories.page', $weeklyTopPosts[0]->category) }}"
                                                        @class([
                                                            'badge mb-2',
                                                            'text-bg-info' =>
                                                                $categoriesLevels[$weeklyTopPosts[0]->category->name] == 1,
                                                            'bg-primary' => $categoriesLevels[$weeklyTopPosts[0]->category->name] == 2,
                                                            'text-bg-success' =>
                                                                $categoriesLevels[$weeklyTopPosts[0]->category->name] == 3,
                                                            'text-bg-warning' =>
                                                                $categoriesLevels[$weeklyTopPosts[0]->category->name] == 4,
                                                            'text-bg-danger' =>
                                                                $categoriesLevels[$weeklyTopPosts[0]->category->name] == 5,
                                                        ])><i
                                                            class="fas fa-circle me-2 small fw-bold"></i>{{ $weeklyTopPosts[0]->category->name }}</a>
                                                    @endif
                                                    <!-- Card title -->
                                                    <h2 class="text-white display-6"><a
                                                            href="{{ route('post', $weeklyTopPosts[0]) }}"
                                                            class="btn-link text-reset stretched-link fw-normal">{{ $weeklyTopPosts[0]->title }}</a>
                                                    </h2>
                                                    <!-- Card info -->
                                                    <ul
                                                        class="nav nav-divider text-white-force align-items-center d-none d-sm-inline-block">
                                                        <li class="nav-item">
                                                            <div class="nav-link">
                                                                <div
                                                                    class="d-flex align-items-center text-white position-relative">
                                                                    <div class="avatar avatar-sm">
                                                                        <img class="avatar-img rounded-circle"
                                                                            referrerpolicy="no-referrer"
                                                                            src="{{ avatar_url($weeklyTopPosts[0]->admin, 'dashboard') }}"
                                                                            alt="avatar">
                                                                    </div>
                                                                    <span class="ms-3">{{ __('web/pages.home.by') }} <a
                                                                            href="{{ route('author', $weeklyTopPosts[0]->admin) }}"
                                                                            class="stretched-link text-reset btn-link">{{ $weeklyTopPosts[0]->admin->f_name }}</a></span>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li class="nav-item">
                                                            {{ request()->is('en/dashboard/*')
                                                                ? \Carbon\Carbon::parse($weeklyTopPosts[0]->created_at)->format('d M Y')
                                                                : \Carbon\Carbon::parse($weeklyTopPosts[0]->created_at)->translatedFormat('d M') }}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-5">
                                    @foreach ($weeklyTopPosts->skip(1) as $post)
                                        <!-- Card item START -->
                                        <div class="card mb-2 mb-md-4">
                                            <div class="row g-3">
                                                <div class="col-4">
                                                    <img class="rounded-3"
                                                        src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                                                        alt="">
                                                </div>
                                                <div class="col-8">
                                                    @if (count($categoriesLevels) > 0)
                                                    <a href="{{ route('categories.page', $post->category) }}"
                                                        @class([
                                                            'badge mb-2',
                                                            'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                                            'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                                            'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                                            'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                                            'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                                                        ])><i
                                                            class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                                                    @endif
                                                    <h5><a href="{{ route('post', $post) }}"
                                                            class="btn-link stretched-link text-reset fw-bold">{{ $post->title }}</a>
                                                    </h5>
                                                    <!-- Card info -->
                                                    <ul
                                                        class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                                        <li class="nav-item">
                                                            <div class="nav-link">
                                                                <div class="d-flex align-items-center position-relative">
                                                                    <div class="avatar avatar-sm">
                                                                        <img class="avatar-img rounded-circle"
                                                                            referrerpolicy="no-referrer"
                                                                            src="{{ avatar_url($post->admin, 'dashboard') }}"
                                                                            alt="avatar">
                                                                    </div>
                                                                    <span class="ms-3">{{ __('web/pages.home.by') }} <a
                                                                            href="{{ route('author', $post->admin) }}"
                                                                            class="stretched-link text-reset btn-link">{{  Str::limit( $post->admin->f_name, 6, ' ..') }}</a></span>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li class="nav-item">
                                                            {{ request()->is('en/dashboard/*')
                                                                ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                                                : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M') }}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card item END -->
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div> <!-- Row END -->
                </div>
            </section>
            <!-- =======================
            Top highlights END -->
        @endif
        @if ($homeSetting->is_followed_posts && Auth::user() && count($followedWritersPosts) > 0)
            <!-- =======================
            Followed Writers’ Posts START -->
            <section class="pt-4">
                <div class="container">
                    <div class="row">
                        <!-- Title -->
                        <div class="col-md-12">
                            <div class="mb-4 d-md-flex justify-content-between align-items-center">
                                <h2 class="m-0"><i class="bi bi-megaphone me-2"></i> {{ __('web/pages.home.followed_writers_title') }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($followedWritersPosts as $post)
                            <!-- Card item START -->
                            <div class="card mb-3 mb-sm-4 col-lg-6">
                                <div class="row g-3">
                                    <div class="col-4">
                                        <img class="rounded-3"
                                            src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                                            alt="">
                                    </div>
                                    <div class="col-8">
                                        @if (count($categoriesLevels) > 0)                                            
                                        <a href="{{ route('categories.page', $post->category) }}"
                                            @class([
                                                'badge mb-2',
                                                'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                                'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                                'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                                'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                                'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                                            ])><i
                                                class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                                        @endif
                                        <h4><a href="{{ route('post', $post) }}"
                                                class="btn-link stretched-link text-reset fw-bold">{{ $post->title }}</a>
                                        </h4>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">
                                                        <div class="avatar avatar-xs">
                                                            <img class="avatar-img rounded-circle"
                                                                referrerpolicy="no-referrer"
                                                                src="{{ avatar_url($post->admin, 'dashboard') }}"
                                                                alt="avatar">
                                                        </div>
                                                        <span class="ms-3">{{ __('web/pages.home.by') }} <a
                                                                href="{{ route('author', $post->admin) }}"
                                                                class="stretched-link text-reset btn-link">{{  Str::limit( $post->admin->f_name, 6, ' ..') }}</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">
                                                {{ request()->is('en/dashboard/*')
                                                    ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                                    : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->
                        @endforeach

                    </div>
                </div>
            </section>
            <!-- =======================
            Followed Writers’ Posts END -->
        @endif
        @if ($homeSetting->is_newsletter)
            <!-- =======================
            Newsletter START -->
            <section class="pt-0">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="bg-dark p-3 p-sm-5 rounded-3 position-relative overflow-hidden">
                                <!-- SVG shape START -->
                                <figure class="position-absolute top-50 start-50 translate-middle">
                                    <svg width="1848" height="481" viewBox="0 0 1848.9 481.8"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path class="fill-success"
                                            d="m779.4 251c-10.3-11.5-19.9-23.8-29.4-36.1-9-11.6-18.4-22.8-27.1-34.7-15.3-21.2-30.2-45.8-54.8-53.3-10.5-3.2-21.6-3.2-30.6 2.5-7.6 4.8-13 12.6-17.3 20.9-10.8 20.6-16.1 44.7-24.6 66.7-7.9 20.2-19.4 38.6-33.8 54.3-14.7 16.2-31.7 30-50.4 41-15.9 9.4-33.4 17.2-52 19.3-18.4 2-38-2.5-56.5-6.2-22.4-4.4-45.1-9.7-67.6-10.9-9.8-0.5-19.8-0.3-29.1 2.3-9.8 2.8-18.7 8.6-26.6 15.2-17.3 14.5-30.2 34.4-43.7 52.9-12.9 17.6-26.8 34.9-45.4 45.4-19.5 11-42.6 12.1-65 6.6-52.3-13.1-93.8-56.5-127.9-101.5-8.8-11.6-17.3-23.4-25.6-35.4-0.6-0.9-1.1-1.8-1.6-2.7-1.1-2.4-0.9-2.6 0.6-1.2 1 0.9 1.9 1.9 2.7 3 35.3 47.4 71.5 98.5 123.2 123.9 22.8 11.2 48.2 17.2 71.7 12.2 23-5 40.6-21.2 55.3-39.7 24.5-30.7 46.5-75.6 87.1-83 19.5-3.5 40.7 0.1 60.6 3.7 21.2 3.9 42.3 9.1 63.6 11.7 17.8 2.3 35.8-0.1 52.2-7 20-8.1 38.4-20.2 54.8-34.6 16.2-14.1 31-30.7 41.8-50.4 11.1-20.2 17-43.7 24.9-65.7 6.1-16.9 13.8-36.2 29.3-44.5 16.1-8.6 37.3-1.9 52.3 10.6 18.7 15.6 31.2 39.2 46.7 58.2" />
                                        <path class="fill-warning"
                                            d="m1157.9 344.9c9.8 7.6 18.9 15.8 28.1 24 8.6 7.7 17.6 15.2 26 23.2 14.8 14.2 29.5 30.9 51.2 34.7 9.3 1.6 18.8 0.9 26.1-3.8 6.1-3.9 10.2-9.9 13.2-16.2 7.6-15.6 10.3-33.2 15.8-49.6 5.2-15.1 13.6-29 24.7-41.3 11.4-12.6 24.8-23.6 40-32.8 12.9-7.8 27.3-14.6 43.1-17.3 15.6-2.6 32.8-0.7 49 0.7 19.6 1.7 39.4 4 58.8 3.4 8.4-0.3 17-1.1 24.8-3.6 8.2-2.7 15.4-7.4 21.6-12.7 13.7-11.6 23.1-26.7 33.3-40.9 9.6-13.5 20.2-26.9 35.3-35.6 15.8-9.2 35.6-11.6 55.2-9.1 45.7 5.8 84.8 34.3 117.6 64.4 8.7 8 17.2 16.2 25.6 24.6 2.5 3.2 1.9 3-1.2 1-34.3-32-69.7-66.9-116.5-81.9-20.5-6.5-42.7-9.2-62.4-4-19.3 5.1-33.1 17.9-44.3 32.2-18.5 23.7-33.9 57.5-68.1 65.5-16.5 3.8-34.9 2.6-52.3 1.3-18.5-1.4-37-3.7-55.4-4.2-15.5-0.5-30.7 2.5-44.2 8.5-16.5 7.2-31.3 17.1-44.3 28.5-12.8 11.2-24.1 24.1-31.9 39-7.9 15.3-11.1 32.5-16.2 48.9-3.9 12.6-9 26.9-21.6 33.9-13.1 7.3-31.9 3.8-45.7-4.1-17.2-10-29.9-26.1-44.6-38.8" />
                                        <path class="fill-warning opacity-6"
                                            d="m1840.8 379c-8.8 40.3-167.8 79.9-300.2 45.3-42.5-11.1-91.4-32-138.7-11.6-38.7 16.7-55 66-90.8 67.4-25.1 1-48.6-20.3-58.1-39.8-31-63.3 50.7-179.9 155.7-208.1 50.4-13.5 97.3-3.2 116.1 1.6 36.3 9.3 328.6 87.4 316 145.2z" />
                                        <path class="fill-success opacity-6"
                                            d="M368.3,247.3C265.6,257.2,134,226,110.9,141.5C85,47.2,272.5-9.4,355.5-30.7s182.6-31.1,240.8-18.6    C677.6-31.8,671.5,53.9,627,102C582.6,150.2,470.9,237.5,368.3,247.3z" />
                                    </svg>
                                </figure>
                                <!-- SVG shape END -->
                                <div class="row">
                                    <div class="col-md-8 col-lg-6 mx-auto text-center py-5 position-relative">
                                        <!-- Title -->
                                        <h2 class="display-5 text-white">{{ __('web/pages.home.newsletter_title') }}</h2>
                                        <p class="text-white">{{ __('web/pages.home.newsletter_desc') }}</p>
                                        <!-- Form -->
                                        <form
                                            class="row row-cols-sm-auto g-2 align-items-center justify-content-center mt-3 subscription-form">
                                            <div class="col-12">
                                                <input name="email" class="form-control form-control-lg"
                                                    placeholder="{{ __('web/pages.home.email_placeholder') }}">
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary btn-lg m-0">
                                                    <span
                                                        class="subscribe-content-btn d-flex justify-content-center align-items-center gap-3">
                                                        {{ __('web/pages.home.subscribe_btn') }}
                                                    </span>
                                                    <span
                                                        class="subscribe-loading-btn d-flex justify-content-center align-items-center gap-3 d-none">
                                                        <div class="loader"></div>
                                                        {{ __('web/pages.home.loading') }}
                                                    </span>
                                                </button>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">

                                                <div
                                                    class="reset-ms row row-cols-sm-auto align-items-center justify-content-center">
                                                    <div id="email_subscription_error"
                                                        class="alert error-ms bg-transparent text-danger p-0 px-1 ms_input_validate d-none"
                                                        role="alert">
                                                    </div>
                                                </div>
                                                <div class="form-text text-white opacity-6 mt-1"> <p>{{ __('web/pages.home.email_privacy') }}</p></div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="subscription-overlay d-none position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                <div
                                    class="subscription-card bg-white rounded-4 p-5 text-center shadow-lg position-relative">

                                    <!-- Icon -->
                                    <div class="mb-3">
                                        <i class="bi bi-check-circle-fill text-success subscription-icon"></i>
                                    </div>

                                    <!-- Title -->
                                    <h3 class="fw-bold mb-2">
                                        {{ __('web/pages.home.sub_success_title') }}
                                    </h3>

                                    <!-- Description -->
                                    <p class="text-muted mb-4">
                                        {{ __('web/pages.home.sub_success_desc') }}
                                    </p>

                                    <!-- Action -->
                                    <button type="button" class="btn btn-primary w-100 hide-subscription-ms">
                                        {{ __('web/pages.home.continue_browsing') }}
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- =======================
            Newsletter END -->
        @endif
    </main>
    <meta name="_token" content="{{ csrf_token() }}">
    <meta name="subscription-store" content="{{ route('subscription.store') }}">
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    @if (request()->segment(1) == 'en')
        <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider.js') }}"></script>
    @else
        <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider-rtl.js') }}"></script>
    @endif
@endsection
<script src="{{ asset('assets/js/home-page.js') }}"></script>
@endsection