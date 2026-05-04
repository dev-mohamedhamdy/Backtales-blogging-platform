@extends('Dashboard.layout')
@section('title', $category->name . ' category | Dashboard')
@section('description', 'View and manage specific category information, including its associated records, translations, and SEO configuration.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
         Main content START -->
        <section class="position-relative">
            <div class="container" data-sticky-container>
                <div class="row">
                    <!-- Main Post START -->
                    <div class="col-lg-12">
                        <!-- Categorie Detail START -->
                        <div class="mb-4">
                            @php
                                $categoriesLevels = categories_levels();
                            @endphp
                            <h1 class="display-4">{{ $category->name }}</h1>
                            <span @class([
                                'badge fs-6 mb-2',
                                'text-bg-info' => $categoriesLevels[$category->name] == 1,
                                'bg-primary' => $categoriesLevels[$category->name] == 2,
                                'text-bg-success' => $categoriesLevels[$category->name] == 3,
                                'text-bg-warning' => $categoriesLevels[$category->name] == 4,
                                'text-bg-danger' => $categoriesLevels[$category->name] == 5,
                            ])>
                                {{ count($posts) }} {{ __('dashboard/categories.single-category.posts') }}
                            </span>
                            <p>{{ $category->description }}</p>
                        </div>
                        <!-- Categorie Detail END -->

                        <div class="row gy-4">
                            <!-- Card item START -->
                            @forelse ($posts as $post)
                                <div class="col-sm-6">
                                    <div class="card">
                                        <!-- Card img -->
                                        <div class="position-relative">
                                            <img class="card-img"
                                                src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                                                alt="{{ __('dashboard/categories.single-category.post_image_alt') }}">
                                        </div>
                                        <div class="card-body px-0 pt-3">
                                            <h4 class="card-title">
                                                <a href="{{ route('post.single', $post) }}"
                                                    class="btn-link text-reset fw-bold">{{ $post->title }}</a>
                                            </h4>
                                            <p class="card-text">{{ $post->description }}</p>

                                            <!-- Card info -->
                                            <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                                <li class="nav-item">
                                                    <div class="nav-link">
                                                        <div class="d-flex align-items-center position-relative">
                                                            <div class="avatar avatar-xs">
                                                                <img referrerpolicy="no-referrer"
                                                                    src="{{ avatar_url($post->admin, 'dashboard') }}"
                                                                    class="rounded-circle"
                                                                    alt="{{ __('dashboard/categories.single-category.admin_avatar_alt') }}">
                                                            </div>
                                                            <span class="ms-3">
                                                                {{ __('dashboard/categories.single-category.by') }}
                                                                <a href="{{ route('admin.details', $post->admin) }}"
                                                                    class="stretched-link text-reset btn-link">
                                                                    {{ $post->admin->f_name . ' ' . $post->admin->l_name }}
                                                                </a>
                                                            </span>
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
                            @empty
                                <div class="col-12">
                                    <div class="d-flex flex-column align-items-center justify-content-center text-center py-5 position-relative"
                                        style="min-height: 50vh;">
                                        <div class="mb-4">
                                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                                style="width: 5rem; height: 5rem;">
                                                <i class="bi bi-journal-x text-primary fs-2"></i>
                                            </div>
                                        </div>
                                        <h4 class="fw-bold text-dark">No Posts Found</h4>
                                        <p class="text-muted mb-4 mx-auto" style="max-width: 420px;">
                                            There are no posts available in this section right now. Try exploring other
                                            categories or check back later.
                                        </p>
                                    </div>
                                </div>
                            @endforelse

                            <!-- Pagination START -->
                            {{ $posts->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom-single') }}
                            <!-- Pagination END -->
                        </div>
                    </div>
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
    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/sticky-js/sticky.min.js') }}"></script>
@endsection
