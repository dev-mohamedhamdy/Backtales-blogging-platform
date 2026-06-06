@extends('Dashboard.layout')
@section('title', 'Admin Dashboard | Overview')
@section('description', 'Comprehensive overview of system statistics, recent activities, and quick access to management tools.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Main contain START -->
        <section class="py-4">
            <div class="container">
                <div class="row g-4">

                    <div class="col-12">
                        <!-- Counter START -->
                        <div class="row g-4">

                            <!-- Counter item -->
                            <div class="col-sm-6 col-lg-3">
                                <div class="card card-body border p-3">
                                    <div class="d-flex align-items-center">
                                        <!-- Icon -->
                                        <div class="icon-xl fs-1 bg-success bg-opacity-10 rounded-3 text-success">
                                            <i class="bi bi-eye"></i>
                                        </div>
                                        <!-- Content -->
                                        <div class="ms-3">
                                            <h3>{{ number_short($totalPostViews) }}</h3>
                                            <h6 class="mb-0">{{ __('dashboard/main.dashboard.post_views') }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Counter item -->
                            <div class="col-sm-6 col-lg-3">
                                <div class="card card-body border p-3">
                                    <div class="d-flex align-items-center">
                                        <!-- Icon -->
                                        <div class="icon-xl fs-1 bg-primary bg-opacity-10 rounded-3 text-primary">
                                            <i class="bi bi-file-earmark-text-fill"></i>
                                        </div>
                                        <!-- Content -->
                                        <div class="ms-3">
                                            <h3>{{ number_short($totalPosts) }}</h3>
                                            <h6 class="mb-0">{{ __('dashboard/main.dashboard.posts') }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Counter item -->
                            <div class="col-sm-6 col-lg-3">
                                <div class="card card-body border p-3">
                                    <div class="d-flex align-items-center">
                                        <!-- Icon -->
                                        <div class="icon-xl fs-1 bg-danger bg-opacity-10 rounded-3 text-danger">
                                            <i class="bi bi-suit-heart-fill"></i>
                                        </div>
                                        <!-- Content -->
                                        <div class="ms-3">
                                            <h3>{{ number_short($totalPostLikes) }}</h3>
                                            <h6 class="mb-0">{{ __('dashboard/main.dashboard.likes') }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Counter item -->
                            <div class="col-sm-6 col-lg-3">
                                <div class="card card-body border p-3">
                                    <div class="d-flex align-items-center">
                                        <!-- Icon -->
                                        <div class="icon-xl fs-1 bg-info bg-opacity-10 rounded-3 text-info">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                        <!-- Content -->
                                        <div class="ms-3">
                                            <h3>{{ number_short($totalUsers) }}</h3>
                                            <h6 class="mb-0">{{ __('dashboard/main.dashboard.users') }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- Counter END -->
                    </div>

                    <div class="col-xl-12">
                        <!-- Chart START -->
                        <div class="card border h-100">

                            <!-- Card header -->
                            <div class="card-header p-3 border-bottom">
                                <h5 class="card-header-title mb-0">{{ __('dashboard/main.dashboard.traffic_stats') }}</h5>
                            </div>
                            <!-- Card body -->
                            <div class="card-body">
                                <!-- Apex chart -->
                                <div id="apexChartTrafficStats" x-data-title="{{ __('dashboard/main.dashboard.total_views') }}" class="mt-2"
                                    stats='{{ json_encode(array_values($totalViewsPerMonth)) }}'
                                    @if (request()->is('en/dashboard')) months='{{ json_encode(array_keys($totalViewsPerMonth)) }}'
								@else
								months='{{ json_encode(translateMonthsToArabic(array_keys($totalViewsPerMonth))) }}' @endif>
                                </div>
                            </div>
                        </div>
                        <!-- Chart END -->
                    </div>

                    <div class="col-md-6 col-xxl-4">
                        <!-- Latest blog START -->
                        <div class="card border h-100">
                            <!-- Card header -->
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('dashboard/main.dashboard.latest_post') }}</h5>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body p-3">

                                <div class="row">
                                    @forelse ($latestPosts as $post)
                                        <!-- Blog item -->
                                        <div class="col-12">
                                            <div class="d-flex align-items-center position-relative">
                                                <img class="w-60 rounded"
                                                    src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                                                    alt="{{ __('dashboard/main.dashboard.post_image_alt') }}">
                                                <div class="ms-3">
                                                    <a href="{{ route('post.single', $post) }}"
                                                        class="h6 stretched-link">{{ $post->title }}</a>
                                                    <p class="small mb-0">
                                                        {{ request()->is('en/dashboard/*')
                                                            ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                                            : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Divider -->
                                        <hr class="my-3">
                                    @empty
                                        <div class="col-12">
                                            <div class="text-center py-5">
                                                <!-- Icon -->
                                                <div class="mb-3 d-flex justify-content-center">
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                        style="width:70px; height:70px;">
                                                        <span class="fw-bold text-muted"><i
                                                                class="bi bi-journal-text text-muted fs-3"></i></span>
                                                    </div>
                                                </div>
                                                <!-- Title -->
                                                <h5 class="fw-bold mb-2">
                                                    No Posts Yet
                                                </h5>
                                                <!-- Description -->
                                                <p class="text-muted mb-0">
                                                    There are no posts available at the moment.
                                                    Once content is published, it will appear here.
                                                </p>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                            <!-- Card body END -->

                            <!-- Card footer -->
                            <div
                                class="card-footer border-top text-center p-3 {{ count($latestPosts) == 0 ? 'd-none' : '' }}">
                                <a href="{{ route('post.list') }}">{{ __('dashboard/buttons.view-all-posts') }}</a>
                            </div>

                        </div>
                        <!-- Latest blog END -->
                    </div>

                    <div class="col-md-6 col-xxl-4">
                        <!-- Recent comment START -->
                        <div class="card border h-100">
                            <!-- Card header -->
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">
                                    {{ __('dashboard/main.dashboard.highest_rated_comments') }}</h5>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body p-3">

                                <div class="row">
                                    @forelse ($highestRatedComments as $comment)
                                        <!-- Comment item -->
                                        <div class="col-12">
                                            <div class="d-flex align-items-center position-relative">

                                                <!-- Avatar -->
                                                <div class="avatar avatar-lg flex-shrink-0">
                                                    <img class="avatar-img rounded-2" referrerpolicy="no-referrer"
                                                        src="{{ avatar_url($comment->user, 'web') }}"
                                                        alt="{{ __('dashboard/main.dashboard.user_avatar') }}">
                                                </div>

                                                <!-- Info -->
                                                <div class="ms-3 w-100">
                                                    <p class="mb-1">
                                                        <a class="h6 fw-normal text-dark text-decoration-none"
                                                            href="{{ route('post', $comment->post).'#comment-'.$comment->id }}">
                                                            {{ Str::limit($comment->content, 120) }}
                                                        </a>
                                                    </p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="small text-muted">
                                                            {{ __('dashboard/main.dashboard.by') }}
                                                            <a href="{{ route('user.details', $comment->user) }}"
                                                                class="text-reset fw-semibold">
                                                                {{ $comment->user->f_name . ' ' . $comment->user->l_name }}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <!-- Divider -->
                                        <hr class="my-3">
                                    @empty
                                        <div class="col-12">
                                            <div class="text-center py-5">
                                                <div class="mb-3 d-flex justify-content-center">
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                        style="width:70px; height:70px;">
                                                        <span class="fw-bold text-muted"><i
                                                                class="bi bi-chat-square-text text-muted fs-3"></i></span>
                                                    </div>
                                                </div>
                                                <!-- Title -->
                                                <h5 class="fw-bold mb-2">
                                                    No Comments Yet
                                                </h5>
                                                <!-- Description -->
                                                <p class="text-muted mb-0">
                                                    There are no top-rated comments available at the moment.
                                                    Once users start interacting, they will appear here.
                                                </p>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Recent comment END -->
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Main contain END -->
        @include('notify::components.notify')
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
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js') }}"></script>
@endsection
@endsection
