@extends('Web.layout')
@section('title', $admin->f_name.' '.$admin->l_name . ' | ' . __('web/pages.author.title_author_at') . ' ' . config('app.name'))
@section('description', __('web/pages.author.meta_description', ['name' => $admin->f_name.' '.$admin->l_name, 'app' => config('app.name')]))
@section('author', $admin->f_name.' '.$admin->l_name)

@section('og-title', $admin->f_name.' '.$admin->l_name . ' | ' . config('app.name'))
@section('og-description', __('web/pages.author.og_description', ['name' => $admin->f_name.' '.$admin->l_name]))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'profile')

@section('twitter-title', $admin->f_name.' '.$admin->l_name . ' | ' . config('app.name'))
@section('twitter-description', __('web/pages.author.og_description', ['name' => $admin->f_name.' '.$admin->l_name]))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <input type="hidden" id="author_id" value="{{ $admin->id }}">
        <!-- ======================= Inner intro START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <!-- Author info START -->
                        <div
                            class="profile_card bg-primary bg-opacity-10 d-md-flex p-3 p-sm-4 my-3 text-center text-md-start rounded">
                            <div class="profile_follow mt-2 text-center">
                                @if (auth()->check())
                                    @can('user.verified', auth()->user())
                                        <button type="button" data-status="{{ $is_following ? 'true' : 'false' }}"
                                            id="btn_follow"
                                            class="btn btn-sm btn-follow btn-outline-primary btn_follow_profile d-inline-flex align-items-center justify-content-center {{ $is_following ? 'active-follow' : '' }}"
                                            >{{ $is_following ? __('web/pages.author.unfollow') : __('web/pages.author.follow') }}</button>
                                    @else
                                        <button type="button" data-status="{{ $is_following ? 'true' : 'false' }}"
                                            id="btn_follow"
                                            class="btn btn-sm btn-follow-maket btn-outline-primary btn_follow_profile d-inline-flex align-items-center justify-content-center {{ $is_following ? 'active-follow' : '' }}"
                                            >{{ $is_following ? __('web/pages.author.unfollow') : __('web/pages.author.follow') }}</button>
                                    @endcan
                                @else
                                    <a href="{{ route('user.signin') }}"
                                        class="btn btn-follow-maket btn-outline-primary btn-sm btn_follow_profile d-inline-flex align-items-center justify-content-center"
                                        >{{ __('web/pages.author.follow') }}</a>
                                @endif
                                @if ($admin->setting->show_followers_count)
                                    <p class="mb-0 text-secondary followers_text">
                                        <span
                                            class="fw-semibold followers_count">{{ number_short(count($admin->followers)) }}</span>
                                        {{ __('web/pages.author.followers') }}
                                    </p>
                                @endif
                            </div>


                            <!-- Avatar -->
                            <div class="me-0 me-md-4">
                                <div class="avatar avatar-xxl">
                                    <img referrerpolicy="no-referrer" src="{{ avatar_url($admin, 'dashboard') }}"
                                        class="rounded-circle avatar-img" alt="avatar">
                                </div>
                                <!-- Post count -->
                                <div class="text-center mt-n3 position-relative">
                                    <span class="badge bg-danger fs-6">{{ __('web/pages.author.'.$admin->role) }} <i
                                            class="bi bi-person-circle"></i></span>
                                </div>
                            </div>
                            <!-- Info -->
                            <div>
                                <h2 class="m-0">{{ $admin->f_name . ' ' . $admin->l_name }}</h2>
                                @if ($admin->profile->state)
                                    <ul class="list-inline">
                                        <li class="list-inline-item">
                                            <i class="bi bi-geo-alt me-1"></i> {{ $admin->profile->state }}
                                        </li>
                                    </ul>
                                @endif
                                @if ($admin->profile->personal_info)
                                    <p class="my-2">
                                        {{ $admin->profile->personal_info }}
                                    </p>
                                @endif
                                <!-- Social icons -->
                                <ul class="nav justify-content-center justify-content-md-start">
                                    @if ($admin->profile->facebook_url)
                                        <li class="nav-item">
                                            <a class="nav-link ps-0 pe-2 fs-5" target="_blank"
                                                href="{{ $admin->profile->facebook_url }}"><i
                                                    class="fab fa-facebook-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($admin->profile->twitter_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" target="_blank"
                                                href="{{ $admin->profile->twitter_url }}"><i
                                                    class="fab fa-twitter-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($admin->profile->linkedin_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" target="_blank"
                                                href="{{ $admin->profile->linkedin_url }}"><i
                                                    class="fab fa-linkedin"></i></a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                        <!-- Author info END -->
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Inner intro END -->
        <!-- =======================
            Main content START -->
        <section class="position-relative pt-0">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-3">
                        <h2>{{ __('web/pages.author.latest_from', ['name' => $admin->f_name]) }}</h2>
                    </div>
                    <!-- Main Post START -->
                    <div class="col-12 posts-container">
                        @include('Web.components.Pages.posts-author')
                    </div>
                    <!-- Load more START -->
                    <div class="col-12 text-center mt-5">
                        <button type="button" class="btn btn-primary-soft {{ !$posts->hasMorePages() ? 'd-none' : '' }}"
                            id="load-more">{{ __('web/pages.author.load_more') }} <i
                                class="bi bi-arrow-down-circle ms-2 align-middle"></i></button>
                    </div>
                    <!-- Load more END -->
                    <!-- Main Post END -->
                </div> <!-- Row end -->
            </div>
        </section>
        <meta name="_token" content="{{ csrf_token() }}">
        <meta name="follow_author" content="{{ route('follow.author') }}">
        @include('notify::components.notify')
        <!-- =======================
            Main content END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>
<script src="{{ asset('assets/js/load-more-pagination.js') }}"></script>
<script src="{{ asset('assets/js/author-follow.js') }}"></script>
@endsection