@extends('Dashboard.layout')
@section('title', $user->f_name . ' ' . $user->l_name. ' profile details | Dashboard')
@section('description', 'View comprehensive user information, manage account roles, and monitor account status or restrictions.')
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
                            <!-- Avatar -->
                            <div class="me-0 me-md-4">
                                <div class="avatar avatar-xxl">
                                    <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                        src="{{ avatar_url($user, 'web') }}"
                                        alt="{{ __('dashboard/users.user-detalis.avatar') }}" />
                                </div>
                                <!-- Post count -->
                                <div class="text-center mt-n3 position-relative">
                                    <span class="badge bg-success fs-6">{{ __('dashboard/users.user-detalis.new_user') }} <i
                                            class="bi bi-person"></i></span>
                                </div>
                            </div>
                            <!-- Info -->
                            <div>
                                <h2 class="m-0">{{ $user->f_name . ' ' . $user->l_name }}</h2>
                                <ul class="list-inline">
                                @if ($user->profile->state)
                                    <li class="list-inline-item">
                                        <i class="bi bi-geo-alt me-1"></i> {{ $user->profile?->state }}
                                    </li>
                                @endif
                                </ul>

                                <p class="my-2">
                                    {{ $user->profile?->personal_info }}
                                </p>
                                <!-- Social icons -->
                                <ul class="nav justify-content-center justify-content-md-start">
                                    @if ($user->profile?->facebook_url)
                                        <li class="nav-item">
                                            <a class="nav-link ps-0 pe-2 fs-5" href="{{ $user->profile?->facebook_url }}"><i
                                                    class="fab fa-facebook-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($user->profile?->twitter_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" href="{{ $user->profile?->twitter_url }}"><i
                                                    class="fab fa-twitter-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($user->profile?->linkedin_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" href="{{ $user->profile?->linkedin_url }}"><i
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

        <!-- ======================= Main content START -->
        <section class="pt-4">
            <div class="container">
                <ul class="nav nav-tabs nav-justified">
                    <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#tab-2-1"> {{ __('dashboard/users.user-detalis.liked_posts') }} </a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#tab-2-2"> {{ __('dashboard/users.user-detalis.your_shares') }} </a> </li>
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#tab-2-3"> {{ __('dashboard/users.user-detalis.saved_posts') }} </a> </li>
                </ul>
                <div class="tab-content">
                    @include('Dashboard.components.Pages.user-interaction-posts')
                </div>
            </div>
        </section>
        <!-- ======================= Main content END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- ======================= JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js') }}"></script>
    <script src="{{ asset('assets/js/user-pagination.js') }}"></script>
@endsection
