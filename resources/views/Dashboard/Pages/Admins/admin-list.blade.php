@extends('Dashboard.layout')
@section('title', 'Admin List | Dashboard')
@section('description', 'Manage system administrators, view their roles, and control administrative access levels.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
        Author list START -->
        <section class="py-4">
            <div class="container">
                <!-- Author list title START -->
                <div class="row g-4 pb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="mb-sm-0 h2">
                                {{ __('dashboard/admins.admin-list.title') }}
                            </h1>
                            <a href="{{ route('admin.add') }}" class="btn btn-sm btn-primary mb-0">
                                <i class="fas fa-plus me-2"></i>
                                {{ __('dashboard/buttons.add_new_admin') }}
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Author list title END -->

                <div class="row g-4">
                    <div class="col-12">
                        <!-- Card START -->
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom p-3">
                                <!-- Search and select START -->
                                <div class="row g-3 align-items-center justify-content-between">
                                    <!-- Search bar -->
                                    <div class="input-group mb-3">
                                        <div class="col-md-8 col-sm-12 col-12">
                                            <form class="rounded position-relative">
                                                <input class="form-control bg-transparent" id="admin-search" type="text"
                                                    placeholder="{{ __('dashboard/admins.admin-list.search_placeholder') }}"
                                                    aria-label="{{ __('dashboard/admins.admin-list.search_aria') }}">

                                                <button id="btn-search-reset" class="btn search-reset d-none"
                                                    type="reset">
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
                                </div>
                                <!-- Search and select END -->
                            </div>
                            <!-- Card header END -->
                            <div id="adminTableDate">
                                @include('Dashboard.components.Pages.admin-table')
                            </div>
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
    <meta name="admin-destroy" content="{{ route('admin.destroy') }}">
    <meta name="admin-update-status" content="{{ route('admin.update-status') }}">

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
    <script src="{{ asset('assets/js/admins-list.js') }}"></script>
@endsection
