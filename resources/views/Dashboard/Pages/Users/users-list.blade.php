@extends('Dashboard.layout')
@section('title', 'Users Management | Dashboard')
@section('description', 'Browse and manage registered users, update account permissions, and monitor system-wide user activity.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Author list START -->
        <section class="py-4">
            <div class="container">
                <!-- Author list title START -->
                <div class="row g-4 pb-4">
                    <div class="col-12">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="mb-sm-0 h2">{{ __('dashboard/users.user-list.users_list') }}</h1>
                        </div>
                    </div>
                </div>
                <!-- Author list title START -->
                <div class="row g-4">
                    <div class="col-12">
                        <!-- Card START -->
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom p-3">
                                <!-- Search and select START -->
                                <div class="row g-3 align-items-center justify-content-between">
                                    <!-- Search bar -->
                                    <div class="col-md-8 col-sm-12 col-12">
                                        <form class="rounded position-relative">
                                            <input class="form-control bg-transparent" id="admin-search" type="text"
                                                placeholder="{{ __('dashboard/users.user-list.search_placeholder') }}"
                                                aria-label="{{ __('dashboard/users.user-list.search_aria') }}">
                                            <button id="btn-search-reset" class="btn search-reset d-none" type="reset">
                                                <i class=" bi bi-x-lg fs-6 "></i>
                                            </button>
                                            <button id="btn-search"
                                                class="btn bg-success h-100 border-0 py-0 position-absolute top-50 end-0 translate-middle-y"
                                                type="submit">
                                                <i class="fas fa-search fs-6 text-light "></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <!-- Search and select END -->
                            </div>
                            <!-- Card header END -->
                            <div id="users-table">
                                @include('Dashboard.components.Pages.user-table')
                            </div>
                        </div>
                        <!-- Card END -->
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Author list END -->
        @include('Dashboard.components.bootstrap-modal')
        @include('notify::components.notify')
        <meta name="user-destroy" content="{{ route('user.destroy') }}">
        <meta name="user-update-status" content="{{ route('user.update.status') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <script src="{{ asset('assets/js/users-list.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
@endsection
