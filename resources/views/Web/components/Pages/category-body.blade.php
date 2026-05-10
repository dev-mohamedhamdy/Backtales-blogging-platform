<!-- Main Post START -->
<div class="col-lg-12">
    <!-- Categorie Detail START -->
    <div class="mb-4">
        <h1 class="display-4">{{ $currentCategory?->name }}</h1>
        <span class="badge text-bg-success fs-6 my-2">{{ count($currentCategory?->posts ?? []) }} {{ __('web/pages.categories.posts_count') }}</span>
        <p>{{ $currentCategory?->description }}</p>
    </div>
    <!-- Categorie Detail START -->
    <div class="row gy-4">
        @forelse ($posts as $post)
            <!-- Card item START -->
            <div class="{{ $loop->index == 0 ? 'col-12' : 'col-6' }}">
                <div class="card">
                    <!-- Card img -->
                    <div class="position-relative">
                        <img class="card-img" src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                            alt="Card image">
                        <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                            <!-- Card overlay bottom -->
                        </div>
                    </div>
                    <div class="card-body px-0 pt-3">
                        <h2 class="card-title"><a href="{{ route('post', $post) }}"
                                class="btn-link text-reset fw-bold">{{ $post->title }}</a></h2>
                        <p class="card-text">{{ $post->description }}</p>
                        <!-- Card info -->
                        <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                            <li class="nav-item">
                                <div class="nav-link">
                                    <div class="d-flex align-items-center position-relative">
                                        <div class="avatar avatar-xs">
                                            <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                                src="{{ avatar_url($post->admin, 'dashboard') }}" alt="avatar">
                                        </div>
                                        <span class="ms-3">{{ __('web/pages.categories.by_author') }} <a href="{{ route('author', $post->admin) }}"
                                                class="stretched-link text-reset btn-link">{{ $post->admin->f_name }}</a></span>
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
                            <i class="bi bi-file-earmark-text text-primary fs-2"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold text-dark">{{ __('web/pages.categories.no_posts_available') }}</h4>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">
                        {{ __('web/pages.categories.no_posts_desc') }}
                    </p>
                </div>
            </div>
        @endforelse
        {{ $posts->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom-single') }}
    </div>
</div>
<!-- Main Post END -->
<!-- Skeleton Loader START -->
<div class="page-loader d-none">
    <div class="skeleton-card">
        <div class="skeleton-img"></div>
        <div class="skeleton-text title"></div>
        <div class="skeleton-text small"></div>
        <div class="skeleton-text small"></div>
    </div>

    <div class="skeleton-card">
        <div class="skeleton-img"></div>
        <div class="skeleton-text title"></div>
        <div class="skeleton-text small"></div>
        <div class="skeleton-text small"></div>
    </div>

    <div class="skeleton-card">
        <div class="skeleton-img"></div>
        <div class="skeleton-text title"></div>
        <div class="skeleton-text small"></div>
        <div class="skeleton-text small"></div>
    </div>
</div>
<!-- Skeleton Loader END -->