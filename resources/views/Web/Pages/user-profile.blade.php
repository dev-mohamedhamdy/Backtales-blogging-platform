@extends('Web.layout')
@section('title', __('web/pages.user-profile.page_title', ['app_name' => config('app.name')]))
@section('description', __('web/pages.user-profile.page_description', ['app_name' => config('app.name')]))
@section('author', auth()->user()->name)

@section('og-title', __('web/pages.user-profile.og_title', ['name' => auth()->user()->name]))
@section('og-description', __('web/pages.user-profile.og_description'))
@section('og-image', auth()->user()->image ? asset('storage/users/' . auth()->user()->image) : asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'profile')

@section('twitter-title', __('web/pages.user-profile.og_title', ['name' => auth()->user()->name]))
@section('twitter-description', __('web/pages.user-profile.og_description'))
@section('twitter-image', auth()->user()->image ? asset('storage/users/' . auth()->user()->image) : asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Inner intro START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <!-- Author info START -->
                        <div
                            class="profile_card bg-primary bg-opacity-10 d-md-flex p-3 p-sm-4 my-3 text-center text-md-start rounded ">
                            <a href="{{ route('user.settings') }}"
                                class="btn btn-xs btn-primary-soft btn_pofile_setting">{{ __('web/pages.user-profile.settings') }}</a>
                            <!-- Avatar -->
                            <div class="me-0 me-md-4">
                                <div class="avatar avatar-xxl">
                                    <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                        src="{{ avatar_url($user, 'web') }}" alt="avatar" />
                                </div>
                                <!-- Post count -->
                                <div class="text-center mt-n3 position-relative">
                                    <span class="badge bg-{{ $user->badge['class'] }} fs-6">{{ __('web/pages.user-profile.'.$user->badge['text_key']) }} <i class="bi bi-person"></i></span>
                                </div>
                            </div>
                            <!-- Info -->

                            <div>
                                <h2 class="m-0">{{ $user->f_name . ' ' . $user->l_name }}</h2>
                                <ul class="list-inline">
                                    @if ($user->email)
                                        <li class="list-inline-item">
                                            <i class="bi bi-envelope me-1"></i> {{ $user->email }}
                                        </li>
                                    @endif
                                    @if ($user->profile->state)
                                        <li class="list-inline-item">
                                            <i class="bi bi-geo-alt me-1"></i> {{ $user->profile->state }}
                                        </li>
                                    @endif
                                </ul>
                                @if ($user->profile->personal_info)
                                    <p class="my-2">
                                        {!! nl2br(e($user->profile->personal_info)) !!}
                                    </p>
                                @endif
                                <!-- Social icons -->
                                <ul class="nav justify-content-center justify-content-md-start">
                                    @if ($user->profile->facebook_url)
                                        <li class="nav-item">
                                            <a class="nav-link ps-0 pe-2 fs-5" href="{{ $user->profile->facebook_url }}"
                                                target="_blank"><i class="fab fa-facebook-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($user->profile->twitter_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" href="{{ $user->profile->twitter_url }}"
                                                target="_blank"><i class="fab fa-twitter-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($user->profile->linkedin_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" href="{{ $user->profile->linkedin_url }}"
                                                target="_blank"><i class="fab fa-linkedin"></i></a>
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

        <!-- ======================= Main content START -->
        <section class="pt-4">
            <div class="container">
                <ul class="nav nav-tabs nav-justified">
                    <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#tab-2-1"> {{ __('web/pages.user-profile.tab_liked_posts') }} </a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#tab-2-2"> {{ __('web/pages.user-profile.tab_my_shares') }} </a> </li>
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#tab-2-3"> {{ __('web/pages.user-profile.tab_saved_posts') }} </a> </li>
                </ul>
                <div class="tab-content">
                    @include('Web.components.Pages.user-interaction-posts')
                </div>
            </div>
        </section>
        <!-- ======================= Main content END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/user-pagination.js') }}"></script>
@endsection