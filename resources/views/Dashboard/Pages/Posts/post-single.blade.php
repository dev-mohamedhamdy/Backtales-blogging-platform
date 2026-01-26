@extends('Dashboard.layout')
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
                        $categoriesLevels = categories_levels()
                    @endphp
                    <a href="{{ route('category.single', $post->category) }}" @class(['badge mb-2', 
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
                                <img class="avatar-img rounded-circle" 
                                     @if ($post->admin->profile->avatar != null)
                                     src="{{ asset('storage/dashboard/assets/images/avatar/' . $post->admin->profile->avatar) }}" 
                                     @else
                                     src="{{ asset('assets/images/avatar/default/' . ($post->admin->profile->gender == 'male' ? 'male.jpg' : ($post->admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}"
                                     @endif
                                     alt="avatar" />
                            </div>
                            <a href="#" class="h5 stretched-link mt-2 mb-0 d-block">{{ $post->admin->f_name.' '.$post->admin->l_name }}</a>
                            <p>{{  __("dashboard/posts.post-single.admin-roles.".$post->admin->role)  }}{{ $post->admin->role == 'owner'? __('dashboard/posts.post-single.admin-roles.owner-title') :($post->admin->role == 'admin' || $post->admin->role == 'writer'?  __('dashboard/posts.post-single.admin-roles.admin-writer-title')  : __('dashboard/posts.post-single.admin-roles.request-title')) }}</p>
                        </div>
                        <hr class="d-none d-lg-block" />
                        <!-- Card info -->
                        <ul class="list-inline list-unstyled">
                            <li class="list-inline-item d-lg-block my-lg-2">
                                {{ date("d M Y", strtotime($post->created_at->toDateString())) }}
                            </li>
                            <li class="list-inline-item d-lg-block my-lg-2">
                                {{ $post->reading_time ?? '0 min' }} {{ __("dashboard/posts.post-single.read") }}
                            </li>
                            <li class="list-inline-item d-lg-block my-lg-2">
                                <a href="#" class="text-body"><i class="far fa-heart me-1"></i></a>
                                266
                            </li>
                            <li class="list-inline-item d-lg-block my-lg-2">
                                <i class="far fa-eye me-1"></i> {{ $post->views_count }} {{ __("dashboard/posts.post-single.views") }}
                            </li>
                        </ul>
                        <!-- Tags -->
                        <ul class="list-inline text-primary-hover mt-0 mt-lg-3">
                            @foreach ($post->tags as $tag)
                                <p class="text-body">#{{ $tag->name }}</p>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <!-- Left sidebar END -->

                <!-- Main Content START -->
                <div class="col-lg-7 mb-5">
                    <!-- Image start -->
                    <figure class="figure mt-2">
                        <a href="{{ asset('storage/dashboard/assets/images/posts/'. $post->image) }}" data-glightbox data-gallery="image-popup">
                            <img class="rounded" src="{{ asset('storage/dashboard/assets/images/posts/'. $post->image) }}" alt="Image" />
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
                                <img src="{{ avatar_url($post->admin, 'dashboard') }}" class="rounded-circle" alt="avatar">
                            </div>
                        </a>
                        <!-- Info -->
                        <div>
                            <div class="d-sm-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="m-0">
                                        <a href="#" class="text-reset">{{ $post->admin->f_name.' '.$post->admin->l_name }}</a>
                                    </h4>
                                    <small>{{  __("dashboard/admins.admin-roles.".$post->admin->role)  }}{{ $post->admin->role == 'owner'? __('dashboard/admins.admin-roles.owner-title') :($post->admin->role == 'admin' || $post->admin->role == 'writer'?  __('dashboard/admins.admin-roles.admin-writer-title')  : __('dashboard/admins.admin-roles.request-title')) }}</small>
                                </div>
                            </div>
                            <p class="my-2">
                                {{ $post->admin->personal_info }}
                            </p>
                            <!-- Social icons -->
                            <ul class="nav">
                                @if ($post->admin->profile->facebook_url)
                                <li class="nav-item">
                                    <a class="nav-link ps-0 pe-2 fs-5" target="_blank" href="{{ $post->admin->profile->facebook_url }}"><i class="fab fa-facebook-square"></i></a>
                                </li>
                                @endif
                                @if ($post->admin->profile->twitter_url)
                                <li class="nav-item">
                                    <a class="nav-link px-2 fs-5" target="_blank" href="{{ $post->admin->profile->twitter_url }}"><i class="fab fa-twitter-square"></i></a>
                                </li>
                                @endif
                                @if ($post->admin->profile->linkedin_url)
                                <li class="nav-item">
                                    <a class="nav-link px-2 fs-5" target="_blank" href="{{ $post->admin->profile->linkedin_url }}"><i class="fab fa-linkedin"></i></a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <!-- Author info END -->

                    <hr />

                    <!-- Comments START -->
                    <div>
                        <h3>{{ __("dashboard/posts.post-single.comments_title", ['count' => 3]) }}</h3>
                        <!-- Comment level 1-->
                        <div class="my-4 d-flex">
                            <img class="avatar avatar-md rounded-circle float-start me-3" src="{{ asset('assets/images/avatar/01.jpg') }}" alt="avatar" />
                            <div>
                                <div class="mb-2 position-relative btn_report">
                                    <h5 class="m-0">Allen Smith </h5>
                                    <span class="me-3 small">
										{{ 
                                            request()->is('en/dashboard/*') 
                                            ? \Carbon\Carbon::parse(strtotime('2026-01-15 02:20:27'))->format('F j, Y \a\t g:i a') 
                                            : \Carbon\Carbon::parse( strtotime('2026-01-15 22:20:27'))->translatedFormat('F j, Y \ف\ي g:i a') 
                                        }}
									</span>
                                    
                                    <div class="nav-item dropdown ms-5 container_report">
                                        <!-- Switch button -->
                                        <a id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown" data-bs-display="static">
                                            <i class="bi bi-exclamation-circle fs-5 text-danger"></i>
                                        </a>
                                        <!-- Dropdown items -->
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="min-width: 220px; padding: 15px;">
                                            <li style="margin-bottom: 10px; font-weight: bold;">{{ __("dashboard/posts.post-single.comments_report") }}</li>
                                            <button class="btn btn-danger w-100" style="width: 100%;">{{ __("dashboard/posts.post-single.comments_delete_ban") }}</button>
                                        </ul>
                                    </div>
                                </div>
                                <p>
                                    Satisfied conveying a dependent contented he gentleman agreeable do be. Warrant private blushes removed an in equally totally if. Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Comments END -->
                </div>
                <!-- Main Content END -->

                <!-- Right sidebar START -->
                <div class="col-lg-3">
                    <div data-sticky data-margin-top="80" data-sticky-for="991">
                        <h4>{{ __("dashboard/posts.post-single.share_title") }}</h4>
                        <ul class="nav text-white-force">
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-facebook" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">
                                    <i class="fab fa-facebook-square align-middle"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-twitter" target="_blank" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ $post->title }}">
                                    <i class="fab fa-twitter-square align-middle"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-linkedin" target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ $post->title }}">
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
    <script src="{{ asset('assets/js/post-single.js') }}"></script>
@endsection

