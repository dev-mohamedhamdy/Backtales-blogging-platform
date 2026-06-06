@extends('Dashboard.layout')
@section('title', 'Search Results for "' . request('search') . '" | Dashboard')
@section('description', 'Browse and filter through system records to find specific entries, categories, or user data quickly and efficiently.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Inner intro START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 mx-auto text-center py-5">
                        <span>{{ __('dashboard/main.search-page.search_results_for') }}</span>
                        <h2 class="display-5">{{ request('search', '') }}</h2>
                        <span class="lead">{{ count($results) }}
                            {{ __('dashboard/main.search-page.result_found') }}</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
                Inner intro END -->

        <!-- =======================
                Main content START -->
        <section class="position-relative pt-0">
            @php
                $categoriesLevels = categories_levels();
            @endphp
            <div class="container">
                <div class="row">
                    <!-- Main Post START -->
                    <div class="col-lg-12 mx-auto">
                        @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'Post')->isNotEmpty())
                            <!-- Posts Result START -->
                            <div class="card border rounded-3 p-3 mb-3">
                                <p class="h2">{{ __('dashboard/main.search-page.posts') }}</p>
                                <!-- Post list table START -->
                                <div class="table-responsive border-0">
                                    <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                                        <!-- Table head -->
                                        <thead class="table-dark">
                                            <tr>
                                                <th scope="col" class="border-0 rounded-start">
                                                    {{ __('dashboard/main.search-page.post_name') }}</th>
                                                <th scope="col" class="border-0">
                                                    {{ __('dashboard/main.search-page.author_name') }}</th>
                                                <th scope="col" class="border-0">
                                                    {{ __('dashboard/main.search-page.published_date') }}</th>
                                                <th scope="col" class="border-0">
                                                    {{ __('dashboard/main.search-page.category') }}</th>
                                                <th scope="col" class="border-0">
                                                    {{ __('dashboard/main.search-page.status') }}</th>
                                            </tr>
                                        </thead>

                                        <!-- Table body START -->
                                        <tbody class="border-top-0">
                                            @foreach ($results as $post)
                                                @if (class_basename(get_class($post)) == 'Post')
                                                    <!-- Table item -->
                                                    <tr>
                                                        <td>
                                                            <h6 class="course-title mt-2 mt-md-0 mb-0">
                                                                <a
                                                                    href="{{ route('post.single', $post) }}">{{ $post->title }}</a>
                                                            </h6>
                                                        </td>
                                                        <td>
                                                            <h6 class="mb-0">
                                                                <a
                                                                    href="{{ route('admin.details', $post->admin) }}">{{ $post->admin->f_name . ' ' . $post->admin->l_name }}</a>
                                                            </h6>
                                                        </td>
                                                        <td>
                                                            {{ request()->is('en/dashboard/*')
                                                                ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                                                : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') }}
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('category.single', $post->category) }}"
                                                                @class([
                                                                    'badge text-bg-warning mb-2',
                                                                    'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                                                    'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                                                    'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                                                    'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                                                    'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                                                                ])>
                                                                <i
                                                                    class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge bg-opacity-10 mb-2 {{ $post->status == 'live' ? 'bg-success text-success' : 'bg-warning text-warning' }}">{{ __('dashboard/main.search-page.post-status.' . $post->status) }}</span>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                        <!-- Table body END -->
                                    </table>
                                </div>
                                <!-- Post list table END -->
                            </div>
                            <!-- Posts Result END -->
                        @endif

                        @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'Category')->isNotEmpty())
                            <!-- Categories Result START -->
                            <div class="card border rounded-3 p-3 mb-3">
                                <div class="row g-4">
                                    <p class="h2">{{ __('dashboard/main.search-page.categories') }}</p>
                                    @foreach ($results as $category)
                                        @if (class_basename(get_class($category)) == 'Category')
                                            <div class="col-md-6 col-xl-4">
                                                <!-- Category item START -->
                                                <div class="card border h-100">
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
                                                            <div>
                                                                <h5 class="mb-0">{{ $category->posts_count }}</h5>
                                                                <h6 class="mb-0 fw-light">
                                                                    {{ __('dashboard/main.search-page.total_posts') }}</h6>
                                                            </div>

                                                            <!-- Avatar group -->
                                                            @if (count($category->posts) != 0)
                                                                <ul class="avatar-group mb-0">
                                                                    @foreach ($category->admin_avatars as $avatar)
                                                                        <li class="avatar avatar-xs">
                                                                            <img referrerpolicy="no-referrer"
                                                                                src="{{ $avatar }}"
                                                                                class="avatar-img rounded-circle"
                                                                                alt="{{ __('dashboard/main.search-page.avatar') }}">
                                                                        </li>
                                                                    @endforeach

                                                                    <li class="avatar avatar-xs">
                                                                        <div class="avatar-img rounded-circle bg-primary"><i
                                                                                class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i>
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                            @else
                                                                <ul class="avatar-group mb-0">
                                                                    <li class="avatar avatar-xs">
                                                                        <div class="avatar-img rounded-circle bg-primary"><i
                                                                                class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i>
                                                                        </div>
                                                                    </li>
                                                                    <li class="avatar avatar-xs">
                                                                        <div class="avatar-img rounded-circle bg-primary"><i
                                                                                class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i>
                                                                        </div>
                                                                    </li>
                                                                    <li class="avatar avatar-xs">
                                                                        <div class="avatar-img rounded-circle bg-primary"><i
                                                                                class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i>
                                                                        </div>
                                                                    </li>
                                                                    <li class="avatar avatar-xs">
                                                                        <div class="avatar-img rounded-circle bg-primary"><i
                                                                                class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i>
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!-- Card body END -->

                                                    <!-- Card footer -->
                                                    <div class="card-footer border-top text-center p-3">
                                                        <a href="{{ route('category.single', $category) }}"
                                                            class="btn btn-primary-soft w-100 mb-0">{{ __('dashboard/buttons.view_posts') }}</a>
                                                    </div>
                                                </div>
                                                <!-- Category item END -->
                                            </div>
                                </div>
                        @endif
                        @endforeach
                    </div>
                    <!-- Categories Result END -->
                    @endif

                    @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'Admin')->isNotEmpty())
                        <!-- Admins Result START -->
                        <div class="card border rounded-3 p-3 mb-3">
                            <p class="h2">{{ __('dashboard/main.search-page.admins') }}</p>
                            <div class="card-body p-3 pb-0">
                                <div class="tab-content py-0 my-0">
                                    <div class="tab-pane fade show active" id="nav-list-tab">
                                        <div class="table-responsive border-0">
                                            <table class="table align-middle p-4 mb-0 table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.admin') }}</th>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.join_date') }}</th>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.email') }}</th>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.role') }}</th>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.status') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="border-top-0">
                                                    @foreach ($results as $admin)
                                                        @if (class_basename(get_class($admin)) == 'Admin')
                                                            <tr>
                                                                <td>
                                                                    <div
                                                                        class="d-flex align-items-center position-relative">
                                                                        <div class="avatar avatar-md">
                                                                            <img referrerpolicy="no-referrer"
                                                                                src="{{ avatar_url($admin, 'dashboard') }}"
                                                                                class="rounded-circle"
                                                                                alt="{{ __('dashboard/main.search-page.avatar') }}">
                                                                        </div>
                                                                        <div class="mb-0 ms-2">
                                                                            <h6 class="mb-0"><a
                                                                                    href="{{ route('admin.details', $admin) }}"
                                                                                    class="stretched-link">{{ $admin->f_name . ' ' . $admin->l_name }}</a>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    {{ request()->is('en/dashboard/*')
                                                                        ? \Carbon\Carbon::parse($admin->created_at)->format('d M Y')
                                                                        : \Carbon\Carbon::parse($admin->created_at)->translatedFormat('d M Y') }}
                                                                </td>
                                                                <td>{{ $admin->email }}</td>
                                                                <td>{{ __('dashboard/main.search-page.admin-roles.' . $admin->role) }}
                                                                </td>
                                                                <td>
                                                                    <span id="status-title"
                                                                        class="badge {{ $admin->status == 'active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10  mb-2">{{ __('dashboard/main.search-page.admin-status.' . $admin->status) }}</span>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Admins Result END -->
                    @endif

                    @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'User')->isNotEmpty())
                        <!-- Users Result START -->
                        <div class="card border rounded-3 p-3 mb-3">
                            <p class="h2">{{ __('dashboard/main.search-page.users') }}</p>
                            <div class="card-body p-3 pb-0">
                                <div class="tab-content py-0 my-0">
                                    <div class="tab-pane fade show active" id="nav-list-tab">
                                        <div class="table-responsive border-0">
                                            <table class="table align-middle p-4 mb-0 table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.user') }}</th>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.join_date') }}</th>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.email') }}</th>
                                                        <th scope="col" class="border-0">
                                                            {{ __('dashboard/main.search-page.reports') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="border-top-0">
                                                    @foreach ($results as $user)
                                                        @if (class_basename(get_class($user)) == 'User')
                                                            <tr>
                                                                <td>
                                                                    <div
                                                                        class="d-flex align-items-center position-relative">
                                                                        <div class="avatar avatar-md">
                                                                            <img referrerpolicy="no-referrer"
                                                                                src="{{ avatar_url($user, 'web') }}"
                                                                                class="rounded-circle"
                                                                                alt="{{ __('dashboard/main.search-page.avatar') }}">
                                                                        </div>
                                                                        <div class="mb-0 ms-2">
                                                                            <h6 class="mb-0"><a
                                                                                    href="{{ route('user.details', $user) }}"
                                                                                    class="stretched-link">{{ $user->f_name . ' ' . $user->l_name }}</a>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    {{ request()->is('en/dashboard/*')
                                                                        ? \Carbon\Carbon::parse($user->created_at)->format('d M Y')
                                                                        : \Carbon\Carbon::parse($user->created_at)->translatedFormat('d M Y') }}
                                                                </td>
                                                                <td>{{ $user->email }}</td>
                                                                <td>0</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Users Result END -->
                    @endif
                </div>
                <div class="col-lg-12 mx-auto">
                    <div @class(['board-message mt-0', 'd-none' => count($results) > 0])>
                        <p class="h2">
                            {{ __('dashboard/main.search-page.no_results_found') }}
                        </p>
                    </div>
                </div>
                <!-- Main Post END -->
            </div> <!-- Row end -->
            </div>
        </section>
        <!-- ======================= Main content END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
                JS libraries, plugins and custom scripts -->
    <!-- Bootstrap JS -->
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
@endsection
