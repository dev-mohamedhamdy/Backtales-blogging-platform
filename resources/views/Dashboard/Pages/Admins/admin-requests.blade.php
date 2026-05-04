@extends('Dashboard.layout')
@section('title', 'Admin Requests | Dashboard')
@section('description', 'Review and process administrative access requests and pending system permissions.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
            Author list START -->
        <section class="py-4">
            <div class="container">
                <!-- Admins Requests title START -->
                <div class="row g-4 pb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="mb-sm-0 h2">{{ __('dashboard/admins.admin-requests.title') }}</h1>
                        </div>
                    </div>
                </div>
                <!-- Admins Requests title END -->

                <div class="row g-4">
                    <div class="col-12">
                        <!-- Card START -->
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom p-3">
                                <!-- Search START -->
                                <div class="row g-3 align-items-center justify-content-between">
                                    <div class="col-md-8">
                                        <form class="rounded position-relative">
                                            <input class="form-control bg-transparent" id="admin-search" type="text"
                                                placeholder="{{ __('dashboard/admins.admin-requests.search_placeholder') }}"
                                                aria-label="{{ __('dashboard/admins.admin-requests.search_aria') }}">
                                            <button id="btn-search-reset" class="btn d-none search-reset" type="reset">
                                                <i class="bi bi-x-lg fs-6"></i>
                                            </button>
                                            <button id="btn-search"
                                                class="btn bg-success h-100 border-0 py-0 position-absolute top-50 end-0 translate-middle-y"
                                                type="submit">
                                                <i class="fas fa-search fs-6 text-light"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <!-- Search END -->
                            </div>
                            <!-- Card header END -->
                            <div id="adminRequestsTable">
                                @include('Dashboard.components.Pages.admin-requests-table')
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Card END -->
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
        Author list END -->

        @include('Dashboard.components.bootstrap-modal')
        @include('notify::components.notify')
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-requests-management" content="{{ route('admin.requests-management') }}">

@endsection


@section('scripts')
    <!-- =======================
        JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js') }}"></script>

    <script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
    <script src="{{ asset('assets/js/admins-requests-list.js') }}"></script>
@endsection
