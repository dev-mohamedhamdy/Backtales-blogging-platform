@extends('Web.layout')
@section('title', $post->title . ' | ' . config('app.name'))
@section('description', Str::limit(strip_tags($post->description), 160))
@section('tags')
@foreach ($post->tags as $tag)
<meta property="article:tag" content="{{ $tag->name }}">
@endforeach
@endsection
@section('author', $post->admin->f_name.' '.$post->admin->l_name)

@section('og-title', $post->title)
@section('og-description', Str::limit(strip_tags($post->description), 160))
@section('og-image', asset('storage/dashboard/assets/images/posts/' . $post->image))
@section('og-type', 'article')

@section('twitter-title', $post->title)
@section('twitter-description', Str::limit(strip_tags($post->description), 160))
@section('twitter-image', asset('storage/dashboard/assets/images/posts/' . $post->image))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <input type="hidden" id="post_id" value="{{ $post->id }}">
        <input type="hidden" id="author_id" value="{{ $post->admin->id }}">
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
                        <a href="{{ route('categories.page', $post->category) }}" @class([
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
                    <ul class="nav mb-3 col-12 p-3">
                        <!-- Like -->
                        <li class="nav-item">
                            @if (auth()->check())
                                @can('user.verified', auth()->user())
                                    <button type="button" id="post_like"
                                        class="btn btn-like rounded-circle me-2 {{ $is_liked ? 'active-like' : '' }}"
                                        data-status="{{ $is_liked ? 'true' : 'false' }}" title="{{ __('web/pages.post.like_title') }}">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                @else
                                    <button type="button" id="post_like"
                                        class="btn btn-like-maket rounded-circle me-2 {{ $is_liked ? 'active-like' : '' }}"
                                        data-status="{{ $is_liked ? 'true' : 'false' }}" title="{{ __('web/pages.post.like_title') }}">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                @endcan
                            @else
                                <a href="{{ route('user.signin') }}" class="btn btn-like-maket rounded-circle me-2">
                                    <i class="bi bi-heart"></i>
                                </a>
                            @endif
                        </li>
                        <!-- Save -->
                        <li class="nav-item">
                            @if (auth()->check())
                                @can('user.verified', auth()->user())
                                    <button type="button" id="post_save"
                                        class="btn btn-save rounded-circle {{ $is_saved ? 'active-save' : '' }}"
                                        data-status="{{ $is_saved ? 'true' : 'false' }}" title="{{ __('web/pages.post.save_title') }}">
                                        <i class="bi bi-bookmark"></i>
                                    </button>
                                @else
                                    <button type="button" id="post_save"
                                        class="btn btn-save-maket rounded-circle {{ $is_saved ? 'active-save' : '' }}"
                                        data-status="{{ $is_saved ? 'true' : 'false' }}" title="{{ __('web/pages.post.save_title') }}">
                                        <i class="bi bi-bookmark"></i>
                                    </button>
                                @endcan
                            @else
                                <a href="{{ route('user.signin') }}" class="btn btn-save-maket rounded-circle">
                                    <i class="bi bi-bookmark"></i>
                                </a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- ======================= Inner intro END -->

        <!-- ======================= Main START -->
        <section class="pt-0">
            <div class="container position-relative" data-sticky-container>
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
                                <a href="{{ route('author', $post->admin) }}"
                                    class="h5 stretched-link mt-2 mb-0 d-block">{{ $post->admin->f_name . ' ' . $post->admin->l_name }}</a>
                                <p>{{ __('dashboard/posts.post-single.admin-roles.' . $post->admin->role) }}{{ $post->admin->role == 'owner' ? __('dashboard/posts.post-single.admin-roles.owner-title') : ($post->admin->role == 'admin' || $post->admin->role == 'writer' ? __('dashboard/posts.post-single.admin-roles.admin-writer-title') : __('dashboard/posts.post-single.admin-roles.request-title')) }}
                                </p>
                            </div>
                            <hr class="d-none d-lg-block" />
                            <!-- Card info -->
                            <ul class="list-inline list-unstyled">
                                <li class="list-inline-item d-lg-block my-lg-2">
                                    {{ request()->is('en/*')
                                        ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                        : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') }}
                                </li>
                                <li class="list-inline-item d-lg-block my-lg-2">
                                    <a href="#" class="text-body"><i class="far fa-heart me-1"></i></a>
                                    <span class="likes_count">{{ number_short(count($post->likes)) }}</span>
                                </li>
                                <li class="list-inline-item d-lg-block my-lg-2">
                                    <i class="far fa-eye me-1"></i> {{ number_short($views) }} {{ __('web/pages.post.views') }}
                                </li>
                            </ul>
                            <!-- Tags -->
                            <ul class="list-inline text-primary-hover mt-0 mt-lg-3">
                                @foreach ($post->tags as $tag)
                                    <li class="list-inline-item">
                                        <a href="{{ route('tag.page', $tag) }}">
                                            <p class="text-body">#{{ $tag->name }}</p>
                                        </a>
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

                        <!-- Related post START -->
                        <div class="mt-5">
                            <h2 class="my-3">
                                <i class="bi bi-symmetry-vertical me-2"></i>{{ __('web/pages.post.related_post') }}
                            </h2>
                            <div class="tiny-slider arrow-hover arrow-blur arrow-white arrow-round">
                                <div class="tiny-slider-inner" data-autoplay="false" data-hoverpause="true" data-gutter="24"
                                    data-arrow="true" data-dots="false" data-items-xl="2" data-items-xs="1">
                                    @foreach ($relatedPosts as $relatedPost)
                                        <!-- Card item START -->
                                        <div class="card">
                                            <!-- Card img -->
                                            <div class="position-relative">
                                                <img class="card-img"
                                                    src="{{ asset('storage/dashboard/assets/images/posts/' . $relatedPost->image) }}"
                                                    alt="Card image" />
                                                <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                                    <!-- Card overlay bottom -->
                                                    <div class="w-100 mt-auto">
                                                        <a href="{{ route('categories.page', $relatedPost->category) }}"
                                                            @class([
                                                                'badge mb-2',
                                                                'text-bg-info' => $categoriesLevels[$relatedPost->category->name] == 1,
                                                                'bg-primary' => $categoriesLevels[$relatedPost->category->name] == 2,
                                                                'text-bg-success' => $categoriesLevels[$relatedPost->category->name] == 3,
                                                                'text-bg-warning' => $categoriesLevels[$relatedPost->category->name] == 4,
                                                                'text-bg-danger' => $categoriesLevels[$relatedPost->category->name] == 5,
                                                            ])><i
                                                                class="fas fa-circle me-2 small fw-bold"></i>{{ $relatedPost->category->name }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body px-0 pt-3">
                                                <h5 class="card-title">
                                                    <a href="{{ route('post', $relatedPost) }}"
                                                        class="btn-link text-reset stretched-link fw-bold">{{ $relatedPost->title }}</a>
                                                </h5>
                                                <!-- Card info -->
                                                <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                                    <li class="nav-item">
                                                        <div class="nav-link">
                                                            <div class="d-flex align-items-center position-relative">
                                                                <div class="avatar avatar-xs">
                                                                    <img class="avatar-img rounded-circle"
                                                                        referrerpolicy="no-referrer"
                                                                        src="{{ avatar_url($relatedPost->admin, 'dashboard') }}"
                                                                        alt="avatar" />
                                                                </div>
                                                                <span class="ms-3">{{ __('web/pages.post.by') }}
                                                                    <a href="{{ route('author', $relatedPost->admin) }}"
                                                                        class="stretched-link text-reset btn-link">{{ $relatedPost->admin->f_name }}</a></span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="nav-item">
                                                        {{ request()->is('en/*')
                                                            ? \Carbon\Carbon::parse($relatedPost->created_at)->format('d M Y')
                                                            : \Carbon\Carbon::parse($relatedPost->created_at)->translatedFormat('d M Y') }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- Card item END -->
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <!-- Related post END -->

                        <!-- Divider -->
                        <hr />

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
                            <div class="w-100">
                                <div class="d-sm-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="m-0">
                                            <a href="{{ route('author', $post->admin) }}"
                                                class="text-reset">{{ $post->admin->f_name . ' ' . $post->admin->l_name }}</a>
                                        </h4>
                                        <small>{{ __('dashboard/admins.admin-roles.' . $post->admin->role) }}{{ $post->admin->role == 'owner' ? __('dashboard/admins.admin-roles.owner-title') : ($post->admin->role == 'admin' || $post->admin->role == 'writer' ? __('dashboard/admins.admin-roles.admin-writer-title') : __('dashboard/admins.admin-roles.request-title')) }}</small>
                                    </div>
                                    @if (auth()->check())
                                        @can('user.verified', auth()->user())
                                            <button type="button" data-status="{{ $is_following ? 'true' : 'false' }}"
                                                id="btn_follow"
                                                class="btn btn-sm btn-follow mt-3 d-inline-flex align-items-center justify-content-center {{ $is_following ? 'active-follow' : '' }}"
                                                >{{ $is_following ? __('web/pages.post.unfollow') : __('web/pages.post.follow') }}</button>
                                        @else
                                            <button type="button" data-status="{{ $is_following ? 'true' : 'false' }}"
                                                id="btn_follow"
                                                class="btn btn-sm btn-follow-maket mt-3 d-inline-flex align-items-center justify-content-center {{ $is_following ? 'active-follow' : '' }}"
                                                >{{ $is_following ? __('web/pages.post.unfollow') : __('web/pages.post.follow') }}</button>
                                        @endcan
                                    @else
                                        <a href="{{ route('user.signin') }}" class="btn btn-sm btn-follow-maket mt-3 d-inline-flex align-items-center justify-content-center"
                                            >{{ __('web/pages.post.follow') }}</a>
                                    @endif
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

                        <!-- Divider -->
                        <hr />

                        <!-- Comments START -->
                        <div>
                            <!-- comment START -->
                            <div class="mb-3">
                                <h3>{{ __('web/pages.post.leave_comment') }}</h3>
                                <small>{{ __('web/pages.post.share_opinion') }}</small>
                                <form class="row g-3 mt-2">

                                    <div class="col-12">
                                        <label class="form-label">{{ __('web/pages.post.your_comment') }}</label>
                                        <textarea class="form-control comment_text" rows="3"></textarea>
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate comment_error d-none"
                                            role="alert"></div>
                                    </div>
                                    <div class="col-12">
                                        @auth
                                            <button type="button"
                                                class="btn btn-primary send_comment d-flex gap-2 align-items-center">
                                                <i class="bi bi-send main-icon"></i>
                                                <div class="loader d-none"></div>
                                                <span class="btn-title">
                                                    {{ __('web/pages.post.send') }}
                                                </span>
                                            </button>
                                        @else
                                            <a href="{{ route('user.signin') }}"
                                                class="btn btn-primary gap-2 align-items-center d-inline-block">
                                                <i class="bi bi-send main-icon"></i> {{ __('web/pages.post.send') }}
                                            </a>
                                        @endauth
                                    </div>
                                </form>
                            </div>
                            <!-- comment END -->
                            <div class="container-comments">
                                @include('Web.components.Pages.post-comments')
                            </div>
                        </div>
                        <!-- Comments END -->
                    </div>
                    <!-- Main Content END -->

                    <!-- Right sidebar START -->
                    <div class="col-lg-3">
                        <div data-sticky data-margin-top="80" data-sticky-for="991">
                            <h4>{{ __('web/pages.post.share_article') }}</h4>
                            @php
                                $currentUrl = urlencode(url()->current());
                                $title = urlencode($post->title ?? config('app.name'));
                            @endphp
                            <input type="hidden" id="user_is_verified"
                                value="{{ auth()->user()?->can('user.verified') ? 1 : 0 }}">
                            <ul class="nav text-white-force share-buttons">

                                {{-- Facebook --}}
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-facebook"
                                        href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}">
                                        <i class="fab fa-facebook-f align-middle"></i>
                                    </a>
                                </li>

                                {{-- Twitter (X) --}}
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-twitter"
                                        href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ $title }}">
                                        <i class="fab fa-twitter align-middle"></i>
                                    </a>
                                </li>

                                {{-- LinkedIn --}}
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-linkedin"
                                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ $currentUrl }}">
                                        <i class="fab fa-linkedin-in align-middle"></i>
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
        @include('notify::components.notify')
        <meta name="_token" content="{{ csrf_token() }}">
        <meta name="like_post_route" content="{{ route('like.post') }}">
        <meta name="save_post_route" content="{{ route('save.post') }}">
        <meta name="share_post_route" content="{{ route('share.post') }}">
        <meta name="follow_author" content="{{ route('follow.author') }}">
        <meta name="track_post_view" content="{{ route('track.post.view') }}">
        <meta name="send_comment_route" content="{{ route('send.comment') }}">
        <meta name="comment_likes_route" content="{{ route('comment.likes') }}">
        <meta name="comment_dislikes_route" content="{{ route('comment.dislikes') }}">
        <meta name="destroy_comment_route" content="{{ route('destroy.comment') }}">
        <meta name="report_comment_route" content="{{ route('report.comment') }}">
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/sticky-js/sticky.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    @if (request()->segment(1) == 'en')
        <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider.js') }}"></script>
    @else
        <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider-rtl.js') }}"></script>
    @endif
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>
<script src="{{ asset('assets/js/author-follow.js') }}"></script>
<script src="{{ asset('assets/js/post-single.js') }}"></script>
@endsection