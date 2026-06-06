@extends('Dashboard.layout')
@section('title', 'Sign Up | Dashboard')
@section('description', 'Create a new administrative account to start managing your projects and accessing the dashboard features.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- ======================= Main contain START -->
        <section class="py-4">
            <div class="container categories-container">
                <div class="row pb-4">
                    <div class="col-12">
                        <!-- Title -->
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="mb-2 mb-sm-0 h2">
                                {{ __('dashboard/categories.categories.title') }}
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ sprintf('%02d', count($categories)) }}
                                </span>
                            </h1>

                            @if (auth()->guard('admin')->user()->can('admin.access'))
                                <a href="{{ route('category.add') }}" class="btn btn-sm btn-primary mb-0">
                                    <i class="fas fa-plus me-2"></i>
                                    {{ __('dashboard/categories.categories.add_new') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    @foreach ($categories as $category)
                        <div class="col-md-6 col-xl-4">
                            <!-- Category item START -->
                            <div class="card border h-100 position-relative">
                                <!-- Card header -->
                                <div class="card-header border-bottom p-0 overflow-hidden"
                                    style="background-image:url({{ $category->name == 'other' ? asset('assets/images/default_other_image.jpg') : asset('storage/dashboard/assets/images/categories/' . $category->image) }}); background-position: center left; background-size: cover;">
                                    <div class="bg-dark-overlay-4 p-4">
                                        <h3 class="mb-0 ms-3 text-white">{{ $category->name }}</h3>
                                    </div>
                                </div>

                                <!-- Card body START -->
                                <div class="card-body p-3">
                                    <p>{{ $category->description }}</p>

                                    <!-- Followers and Post -->
                                    <div class="d-flex justify-content-between">
                                        <!-- Total post -->
                                        <div>
                                            <h5 class="mb-0">{{ $category->posts_count }}</h5>
                                            <h6 class="mb-0 fw-light">
                                                {{ __('dashboard/categories.categories.total_posts') }}
                                            </h6>
                                        </div>

                                        <!-- Avatar group -->
                                        @if ($category->posts_count != 0)
                                            <ul class="avatar-group mb-0">
                                                @foreach ($category->admin_avatars as $avatar)
                                                    <li class="avatar avatar-xs">
                                                        <img referrerpolicy="no-referrer"
                                                            src="{{ $avatar }}"
                                                            class="avatar-img rounded-circle" alt="avatar">
                                                    </li>
                                                @endforeach

                                                <li class="avatar avatar-xs">
                                                    <div class="avatar-img rounded-circle bg-primary">
                                                        <i
                                                            class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i>
                                                    </div>
                                                </li>
                                            </ul>
                                        @else
                                            <ul class="avatar-group mb-0">
                                                @for ($i = 0; $i < 4; $i++)
                                                    <li class="avatar avatar-xs">
                                                        <div class="avatar-img rounded-circle bg-primary">
                                                            <i
                                                                class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i>
                                                        </div>
                                                    </li>
                                                @endfor
                                            </ul>
                                        @endif
                                    </div>

                                </div>
                                <!-- Card body END -->

                                <!-- Card footer -->
                                <div class="card-footer border-top text-center p-3 d-flex gap-2">
                                    <a href="{{ route('category.single', $category) }}"
                                        class="btn btn-primary-soft w-100 mb-0">
                                        {{ __('dashboard/buttons.view_posts') }}
                                    </a>

                                    @if (auth()->guard('admin')->user()->can('admin.access'))
                                        <a href="{{ route('category.edit', $category) }}"
                                            class="btn btn-light-soft position-absolute top-0 end-0 btn-round m-1"
                                            data-bs-placement="top"
                                            title="{{ __('dashboard/categories.categories.edit') }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button class="btn btn-danger-soft w-100 mb-0" data-bs-toggle="modal"
                                            @disabled($category->name == 'other') data-bs-target="#generalModal"
                                            data-x-id="{{ $category->id }}" data-x-name="{{ $category->name }}"
                                            data-message-modal="{{ __('dashboard/categories.categories.delete_message') }}"
                                            data-header-modal="{{ __('dashboard/categories.categories.delete_header') }}"
                                            data-btn-class-modal="btn-danger" data-btn-class-rem-modal="btn-success"
                                            data-btn-content-modal="{{ __('dashboard/buttons.delete_btn') }}"
                                            data-bs-placement="top"
                                            title="{{ __('dashboard/categories.categories.delete') }}">
                                            {{ __('dashboard/buttons.delete_btn') }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <!-- Category item END -->
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @include('notify::components.notify')
        @include('Dashboard.components.bootstrap-modal')
        <meta name="category-destroy" content="{{ route('category.destroy') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- ======================= Main contain END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
            JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js') }}"></script>
    <script src="{{ asset('assets/js/categories.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
@endsection
