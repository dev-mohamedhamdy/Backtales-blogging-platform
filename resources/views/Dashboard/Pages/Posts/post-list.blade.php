@extends('Dashboard.layout')
@section('title', 'Posts Management | Dashboard')
@section('description', 'View and manage all blog posts, including status tracking, localized content, and publication scheduling.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Post list START -->
        <section class="py-4">
            <div class="container">
                <div class="row pb-4">
                    <div class="col-12">
                        <!-- Title -->
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="mb-2 mb-sm-0 h2">
                                {{ __('dashboard/posts.post-list.post_list') }}
                                <span
                                    class="badge bg-primary bg-opacity-10 text-primary posts-count">{{ sprintf('%02d', $posts->total()) }}</span>
                            </h1>
                            <a href="{{ route('post.add') }}" class="btn btn-sm btn-primary mb-0">
                                <i class="fas fa-plus me-2"></i>{{ __('dashboard/buttons.add_post') }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Post list table START -->
                        <div class="card border bg-transparent rounded-3">

                            <!-- Card body START -->
                            <div class="card-body p-3">

                                <!-- Search and select START -->
                                <div class="row g-3 align-items-center justify-content-between mb-3">
                                    <!-- Search -->
                                    <div class="col-md-8 col-sm-12 col-12">
                                        <form class="rounded position-relative">
                                            <input class="form-control bg-transparent" id="post-search" type="text"
                                                placeholder="{{ __('dashboard/posts.post-list.search') }}"
                                                aria-label="Search">
                                            <button id="btn-search-reset" class="btn search-reset d-none" type="reset"><i
                                                    class="bi bi-x-lg fs-6"></i></button>
                                            <button id="btn-search"
                                                class="btn bg-success h-100 border-0 py-0 position-absolute top-50 end-0 translate-middle-y"
                                                type="submit">
                                                <i class="fas fa-search fs-6 text-light"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Sort option -->
                                    <div class="col-md-3">
                                        <form>
                                            <select class="form-select z-index-9 bg-transparent" id="sort-select"
                                                aria-label=".form-select-sm">
                                                <option value="">{{ __('dashboard/posts.post-list.sort_by') }}
                                                </option>
                                                <option value="newest" @selected(request('sort') == 'newest')>
                                                    {{ __('dashboard/posts.post-list.newest') }}</option>
                                                <option value="oldest" @selected(request('sort') == 'oldest')>
                                                    {{ __('dashboard/posts.post-list.oldest') }}</option>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                                <!-- Search and select END -->

                                <!-- Post list table START -->
                                <div id="posts-container">
                                    @include('Dashboard.components.Pages.post-table')
                                </div>
                            </div>
                        </div>
                        <!-- Post list table END -->
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Post list END -->
        @include('notify::components.notify')
        @include('Dashboard.components.bootstrap-modal')
        <meta name="admin-id" content="{{ auth()->guard('admin')->user()->id }}">
        <meta name="post-destroy" content="{{ route('post.destroy') }}">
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
    <script src="{{ asset('assets/vendor/quill/js/quill.min.js') }}"></script>
    <script src="{{ asset('assets/js/posts-list.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
@endsection
