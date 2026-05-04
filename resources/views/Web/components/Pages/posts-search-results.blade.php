@php
    $categoriesLevels = categories_levels();
@endphp
@forelse ($posts as $post)
    <!-- Card item START -->
    <div class="card border rounded-3 up-hover p-4 mb-4">
        <div class="row g-3">
            <div class="col-sm-9">
                <!-- Categories -->
                <a href="{{ route('categories.page', $post->category) }}" @class([
                    'badge mb-2',
                    'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                    'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                    'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                    'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                    'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                ])><i
                        class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                <!-- Title -->
                <h3 class="card-title">
                    <a href="{{ route('post', $post) }}" class="btn-link text-reset">{{ $post->title }}</a>
                </h3>
                <!-- Card info -->
                <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                    <li class="nav-item">
                        <div class="nav-link">
                            <div class="d-flex align-items-center position-relative">
                                <div class="avatar avatar-xs">
                                    <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                        src="{{ avatar_url($post->admin, 'dashboard') }}" alt="avatar">
                                </div>
                                <span class="ms-3">by <a href="{{ route('author', $post->admin) }}"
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
            <!-- Image -->
            <div class="col-sm-3">
                <img class="rounded-3" src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                    alt="Card image">
            </div>
        </div>
    </div>
    <!-- Card item END -->
@empty
    <div class="text-center">
        <div class="mb-4">
            <i class="bi bi-search" style="font-size: 48px; color: #adb5bd;"></i>
        </div>
        <h4 class="fw-bold mb-2">No Results Found</h4>
        <p class="text-muted mb-4">
            We couldn't find any results matching your search.
            Try using different keywords or check your spelling.
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary px-4">
            Back to Home
        </a>
    </div>
@endforelse
<!-- pagination START -->
{{ $posts->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom-single') }}
<!-- pagination END -->
