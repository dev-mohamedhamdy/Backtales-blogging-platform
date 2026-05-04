@extends('Dashboard.layout')
@section('title', 'My profile | Dashboard')
@section('description', 'Manage your personal administrative information, update security credentials, and customize your dashboard experience.')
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
                            <a href="{{ route('admin.profile.settings') }}"
                                class="btn btn-xs btn-primary-soft btn_pofile_setting">{{ __('dashboard/buttons.settings') }}</a>
                            <!-- Avatar -->
                            <div class="me-0 me-md-4">
                                <div class="avatar avatar-xxl">
                                    <img referrerpolicy="no-referrer" src="{{ avatar_url($admin, 'dashboard') }}"
                                        class="rounded-circle avatar-img" alt="avatar">
                                </div>
                                <!-- Post count -->
                                <div class="text-center mt-n3 position-relative">
                                    <span
                                        class="badge bg-danger fs-6">{{ __('dashboard/admins.admin-roles.' . $admin->role) }}
                                        <i class="bi bi-person-circle"></i></span>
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
                        <h2>{{ __('dashboard/admins.admin-profile.latest_from') . ' ' . $admin->f_name }}</h2>
                    </div>
                    <!-- Main Post START -->
                    <div class="col-12 posts-container">
                        @include('Dashboard/components/Pages/posts-profile')
                    </div>
                    <!-- Load more START -->
                    <div class="col-12 text-center mt-5">
                        <button type="button" class="btn btn-primary-soft {{ !$posts->hasMorePages() ? 'd-none' : '' }}"
                            id="load-more">{{ __('dashboard/buttons.load_more_post') }} <i
                                class="bi bi-arrow-down-circle ms-2 align-middle"></i></button>
                    </div>
                    <!-- Load more END -->
                    <!-- Main Post END -->
                </div> <!-- Row end -->
            </div>
        </section>
        <!-- =======================
            Main content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
            JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/load-more-pagination.js') }}"></script>
@endsection
