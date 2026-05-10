@extends('Dashboard.layout')
@section('title', 'Post Details | Dashboard')
@section('description', 'Review full post content, manage metadata, and monitor engagement metrics for this specific publication.')
@section('main')
    <!-- ======================= Header END -->

    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- Divider -->
        <div class="border-bottom border-primary border-1 opacity-1"></div>

        <!-- ======================= Inner intro START -->
        <section class="pb-3 pb-lg-5">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        @php
                            $categoriesLevels = categories_levels();
                        @endphp
                        <a href="{{ route('category.single', $post->category) }}" @class([
                            'badge mb-2',
                            'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                            'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                            'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                            'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                            'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                        ])>
                            <i class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}
                        </a>
                        <h1>{{ $post->title }}</h1>
                        <p class="lead">{{ $post->description }}</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Inner intro END -->

        <!-- ======================= Main START -->
        <section class="pt-0">
            <div class="container" data-sticky-container>
                <div class="row">
                    <!-- Left sidebar START -->
                    <div class="col-lg-2">
                        <div class="text-start text-lg-center mb-5" data-sticky data-margin-top="80" data-sticky-for="991">
                            <!-- Author info -->
                            <div class="position-relative">
                                <div class="avatar avatar-xl">
                                    <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                        src="{{ avatar_url($post->admin, 'dashboard') }}" alt="avatar" />
                                </div>
                                <a href="#"
                                    class="h5 stretched-link mt-2 mb-0 d-block">{{ $post->admin->f_name . ' ' . $post->admin->l_name }}</a>
                                <p>{{ __('dashboard/posts.post-single.admin-roles.' . $post->admin->role) }}{{ $post->admin->role == 'owner' ? __('dashboard/posts.post-single.admin-roles.owner-title') : ($post->admin->role == 'admin' || $post->admin->role == 'writer' ? __('dashboard/posts.post-single.admin-roles.admin-writer-title') : __('dashboard/posts.post-single.admin-roles.request-title')) }}
                                </p>
                            </div>
                            <hr class="d-none d-lg-block" />
                            <!-- Card info -->
                            <ul class="list-inline list-unstyled">
                                <li class="list-inline-item d-lg-block my-lg-2">
                                    {{ request()->is('en/dashboard/*')
                                        ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                        : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') }}
                                </li>
                                <li class="list-inline-item d-lg-block my-lg-2">
                                    <a href="#" class="text-body"><i class="far fa-heart me-1"></i></a>
                                    266
                                </li>
                                <li class="list-inline-item d-lg-block my-lg-2">
                                    <i class="far fa-eye me-1"></i> {{ $post->views_count }}
                                    {{ __('dashboard/posts.post-single.views') }}
                                </li>
                            </ul>
                            <!-- Tags -->
                            <ul class="list-inline text-primary-hover mt-0 mt-lg-3">
                                @foreach ($post->tags as $tag)
                                    <li class="list-inline-item">
                                        <p class="text-body">#{{ $tag->name }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <!-- Left sidebar END -->

                    <!-- Main Content START -->
                    <div class="col-lg-7 mb-5">
                        <!-- Image start -->
                        <figure class="figure mt-2">
                            <a href="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}" data-glightbox
                                data-gallery="image-popup">
                                <img class="rounded"
                                    src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                                    alt="Image" />
                            </a>
                        </figure>
                        <!-- Image end -->

                        <div class="ql-editor post-content">
                            {!! $post->content !!}
                        </div>

                        <!-- Author info START -->
                        <div class="d-flex py-4">
                            <!-- Avatar -->
                            <a href="#">
                                <div class="avatar avatar-xxl me-4">
                                    <img referrerpolicy="no-referrer" src="{{ avatar_url($post->admin, 'dashboard') }}"
                                        class="rounded-circle" alt="avatar">
                                </div>
                            </a>
                            <!-- Info -->
                            <div>
                                <div class="d-sm-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="m-0">
                                            <a href="#"
                                                class="text-reset">{{ $post->admin->f_name . ' ' . $post->admin->l_name }}</a>
                                        </h4>
                                        <small>{{ __('dashboard/admins.admin-roles.' . $post->admin->role) }}{{ $post->admin->role == 'owner' ? __('dashboard/admins.admin-roles.owner-title') : ($post->admin->role == 'admin' || $post->admin->role == 'writer' ? __('dashboard/admins.admin-roles.admin-writer-title') : __('dashboard/admins.admin-roles.request-title')) }}</small>
                                    </div>
                                </div>
                                <p class="my-2">
                                    {{ $post->admin->personal_info }}
                                </p>
                                <!-- Social icons -->
                                <ul class="nav">
                                    @if ($post->admin->profile->facebook_url)
                                        <li class="nav-item">
                                            <a class="nav-link ps-0 pe-2 fs-5" target="_blank"
                                                href="{{ $post->admin->profile->facebook_url }}"><i
                                                    class="fab fa-facebook-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($post->admin->profile->twitter_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" target="_blank"
                                                href="{{ $post->admin->profile->twitter_url }}"><i
                                                    class="fab fa-twitter-square"></i></a>
                                        </li>
                                    @endif
                                    @if ($post->admin->profile->linkedin_url)
                                        <li class="nav-item">
                                            <a class="nav-link px-2 fs-5" target="_blank"
                                                href="{{ $post->admin->profile->linkedin_url }}"><i
                                                    class="fab fa-linkedin"></i></a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                        <!-- Author info END -->

                        <hr />

                        <!-- Comments START -->
                        <div class="comments {{ count($comments) == 0 ? 'd-none' : '' }}">
                            <h3><span class="comments_count">{{ number_short(count($comments)) }}</span> {{ __('dashboard/posts.post-single.comments') }}</h3>
                            @foreach ($comments as $comment)
                                <!-- Comment level 1-->
                                <div class="my-2 p-3 d-flex comment-card">
                                    <img class="avatar avatar-md rounded-circle float-start me-3"
                                        referrerpolicy="no-referrer" src="{{ avatar_url($comment->user, 'web') }}"
                                        alt="avatar" />
                                    <div class="w-100">
                                        <div class="mb-2 position-relative btn_report">
                                            <h5 class="m-0"><a
                                                    href="{{ route('user.details', $comment->user) }}">{{ $comment->user->f_name . ' ' . $comment->user->l_name }}</a>
                                            </h5>
                                            <span class="me-3 small">
                                                @php
                                                    $date = \Carbon\Carbon::parse($comment->created_at);
                                                    if (request()->is('en/*')) {
                                                        echo $date->format('M j, Y \a\t g:i a');
                                                    } else {
                                                        echo $date
                                                            ->locale(app()->getLocale())
                                                            ->translatedFormat('j M Y في g:i a');
                                                    }
                                                @endphp
                                            </span>
                                        </div>
                                        <p>
                                            {!! nl2br(e($comment->content)) !!}
                                        </p>
                                        <div class="d-flex align-items-center justify-content-end gap-3 mt-2">
                                            <!-- Like -->
                                            <button type="button" disabled
                                                class="btn btn-sm btn-outline-success d-flex align-items-center gap-1 btn-comment-like">
                                                <i class="bi bi-hand-thumbs-up"></i>
                                                <span
                                                    class="like-count">{{ number_short($comment->likes_count ?? 0) }}</span>
                                            </button>
                                            <!-- Dislike -->
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1 btn-comment-dislike"
                                                disabled>
                                                <i class="bi bi-hand-thumbs-down"></i>
                                                <span
                                                    class="dislike-count">{{ number_short($comment->dislikes_count ?? 0) }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="w-100 text-center py-5 empty-comments {{ count($comments) != 0 ? 'd-none' : '' }}">
                            <div class="mb-3">
                                <i class="bi bi-chat-dots fs-1 text-muted"></i>
                            </div>

                            <h5 class="mb-2 fw-semibold">
                                {{ __('dashboard/posts.post-single.be_the_first') }}
                            </h5>

                            <p class="text-muted mb-3">
                                {{ __('dashboard/posts.post-single.no_comments_yet') }}
                            </p>

                            <div class="d-flex justify-content-center gap-3 text-muted fs-4">
                                <i class="bi bi-hand-thumbs-up"></i>
                                <i class="bi bi-chat"></i>
                                <i class="bi bi-emoji-smile"></i>
                            </div>
                        </div>
                        <!-- Comments END -->
                    </div>
                    <!-- Main Content END -->

                    <!-- Right sidebar START -->
                    <div class="col-lg-3">
                        <div data-sticky data-margin-top="80" data-sticky-for="991">
                            <h4>{{ __('dashboard/posts.post-single.share_title') }}</h4>
                            <ul class="nav text-white-force">
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-facebook"
                                        target="_blank"
                                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">
                                        <i class="fab fa-facebook-square align-middle"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-twitter"
                                        target="_blank"
                                        href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ $post->title }}">
                                        <i class="fab fa-twitter-square align-middle"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-linkedin"
                                        target="_blank"
                                        href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ $post->title }}">
                                        <i class="fab fa-linkedin align-middle"></i>
                                    </a>
                                </li>
                            </ul>
                            <!-- Advertisement -->
                            <div class="mt-4">
                                <a href="#" class="d-block card-img-flash">
                                    <img src="{{ asset('assets/images/adv.png') }}" alt="" />
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Right sidebar END -->
                </div>
            </div>
        </section>
        <!-- ======================= Main END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- ======================= Footer START -->
@endsection


@section('scripts')
    <!-- ======================= JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- First scripts -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/sticky-js/sticky.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.js') }}"></script>
@endsection
<!-- Vendors -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
<script src="{{ asset('assets/vendor/tiny-slider/tiny-slider.js') }}"></script>
@endsection
