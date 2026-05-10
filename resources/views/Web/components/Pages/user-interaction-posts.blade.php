@php
    $categoriesLevels = categories_levels();
@endphp

<!-- ===================== TAB 1 : LIKED ===================== -->
<div class="tab-pane show active" id="tab-2-1">
    <div class="col-12">
        <div class="row gy-4" id="liked-container">
            @if ($user->setting->show_likes || $user->id == auth()->id())                
                @if(count($liked_posts))

                    @foreach ($liked_posts as $postLiked)
                        <div class="col-sm-6 col-lg-4">
                            <div class="card">
                                <div class="position-relative">
                                    <img class="card-img"
                                        src="{{ asset('storage/dashboard/assets/images/posts/'.$postLiked->image) }}"
                                        alt="{{ __('web/pages.user-profile.card_image') }}">

                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <div class="w-100 mt-auto">
                                            <a href="{{ route('categories.page', $postLiked->category) }}" @class(['badge mb-2', 
                                            'text-bg-info' => $categoriesLevels[$postLiked->category->name] == 1,
                                            'bg-primary' => $categoriesLevels[$postLiked->category->name] == 2,
                                            'text-bg-success' => $categoriesLevels[$postLiked->category->name] == 3,
                                            'text-bg-warning' => $categoriesLevels[$postLiked->category->name] == 4,
                                            'text-bg-danger' => $categoriesLevels[$postLiked->category->name] == 5,
                                            ])><i class="fas fa-circle me-2 small fw-bold"></i>{{ $postLiked->category->name }}</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title">
                                        <a href="{{ route('post', $postLiked) }}"
                                        class="btn-link text-reset fw-bold">
                                            {{ $postLiked->title }}
                                        </a>
                                    </h4>

                                    <p class="card-text">{{ $postLiked->description }}</p>
                                    
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block mt-2">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <div class="avatar avatar-xs">
                                                        <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                                            src="{{ avatar_url($postLiked->admin, 'dashboard') }}" alt="avatar">
                                                    </div>
                                                    <span class="ms-3">{{ __('web/pages.user-profile.by') }} <a href="{{ route('author', $postLiked->admin) }}"
                                                            class="stretched-link text-reset btn-link">{{ $postLiked->admin->f_name }}</a></span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{ $liked_posts->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom-single') }}

                @else

                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center p-5">
                                <div class="mb-3">
                                    <i class="far fa-heart fa-3x text-muted"></i>
                                </div>
                                <h5 class="mb-2">{{ __('web/pages.user-profile.no_liked_posts') }}</h5>
                                @if ($user->id == auth()->id())
                                <p class="text-muted mb-3">
                                    {{ __('web/pages.user-profile.liked_posts_desc') }}
                                </p>
                                <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                                    {{ __('web/pages.user-profile.browse_posts') }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>

                @endif
            @else
                <div class="col-12 text-center py-5">
                    <i class="fas fa-heart text-muted mb-2"></i>
                    <p class="text-muted mb-0 small">
                        {{ __('web/pages.user-profile.likes_private') }}
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>


<!-- ===================== TAB 2 : SHARES ===================== -->
<div class="tab-pane" id="tab-2-2">
    <div class="col-12">
        <div class="row gy-4" id="shares-container">
            @if ($user->setting->show_shared || $user->id == auth()->id())
                @if(count($shares))

                    @foreach ($shares as $postShared)
                        <div class="col-sm-6 col-lg-4">
                            <div class="card">
                                <div class="position-relative">
                                    <img class="card-img" src="{{ asset('storage/dashboard/assets/images/posts/'.$postShared->image) }}" alt="{{ __('web/pages.user-profile.card_image') }}">

                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <div class="w-100 mt-auto">
                                            <a href="{{ route('categories.page', $postShared->category) }}" @class(['badge mb-2', 
                                            'text-bg-info' => $categoriesLevels[$postShared->category->name] == 1,
                                            'bg-primary' => $categoriesLevels[$postShared->category->name] == 2,
                                            'text-bg-success' => $categoriesLevels[$postShared->category->name] == 3,
                                            'text-bg-warning' => $categoriesLevels[$postShared->category->name] == 4,
                                            'text-bg-danger' => $categoriesLevels[$postShared->category->name] == 5,
                                            ])><i class="fas fa-circle me-2 small fw-bold"></i>{{ $postShared->category->name }}</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title">
                                        <a href="{{ route('post', $postShared) }}"
                                        class="btn-link text-reset fw-bold">
                                            {{ $postShared->title }}
                                        </a>
                                    </h4>

                                    <p class="card-text">{{ $postShared->description }}</p>
                                    
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block mt-2">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <div class="avatar avatar-xs">
                                                        <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                                            src="{{ avatar_url($postShared->admin, 'dashboard') }}" alt="avatar">
                                                    </div>
                                                    <span class="ms-3">{{ __('web/pages.user-profile.by') }} <a href="{{ route('author', $postShared->admin) }}"
                                                            class="stretched-link text-reset btn-link">{{ $postShared->admin->f_name }}</a></span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{ $shares->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom-single') }}

                @else

                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center p-5">
                                <div class="mb-3">
                                    <i class="fas fa-share-square fa-3x text-muted"></i>
                                </div>
                                <h5 class="mb-2">{{ __('web/pages.user-profile.no_shared_posts') }}</h5>
                                @if ($user->id == auth()->id())    
                                <p class="text-muted mb-3">
                                    {{ __('web/pages.user-profile.shared_posts_desc') }}
                                </p>
                                <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                                    {{ __('web/pages.user-profile.explore_posts') }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>

                @endif
            @else
                <div class="col-12 text-center py-5">
                    <i class="fas fa-share-alt text-muted mb-2"></i>
                    <p class="text-muted mb-0 small">
                        {{ __('web/pages.user-profile.shares_private') }}
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>


<!-- ===================== TAB 3 : SAVED ===================== -->
<div class="tab-pane" id="tab-2-3">
    <div class="col-12">
        <div class="row gy-4" id="saved-container">
            @if ($user->setting->show_saved || $user->id == auth()->id())    
                @if(count($saved_posts))

                    @foreach ($saved_posts as $savedPost)
                        <div class="col-sm-6 col-lg-4">
                            <div class="card">
                                <div class="position-relative">
                                    <img class="card-img"
                                        src="{{ asset('storage/dashboard/assets/images/posts/'.$savedPost->image) }}"
                                        alt="{{ __('web/pages.user-profile.card_image') }}">

                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <div class="w-100 mt-auto">
                                            <a href="{{ route('categories.page', $savedPost->category) }}" @class(['badge mb-2', 
                                            'text-bg-info' => $categoriesLevels[$savedPost->category->name] == 1,
                                            'bg-primary' => $categoriesLevels[$savedPost->category->name] == 2,
                                            'text-bg-success' => $categoriesLevels[$savedPost->category->name] == 3,
                                            'text-bg-warning' => $categoriesLevels[$savedPost->category->name] == 4,
                                            'text-bg-danger' => $categoriesLevels[$savedPost->category->name] == 5,
                                            ])><i class="fas fa-circle me-2 small fw-bold"></i>{{ $savedPost->category->name }}</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title">
                                        <a href="{{ route('post', $savedPost) }}"
                                        class="btn-link text-reset fw-bold">
                                            {{ $savedPost->title }}
                                        </a>
                                    </h4>

                                    <p class="card-text">{{ $savedPost->description }}</p>
                                    
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block mt-2">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <div class="avatar avatar-xs">
                                                        <img class="avatar-img rounded-circle" referrerpolicy="no-referrer"
                                                            src="{{ avatar_url($savedPost->admin, 'dashboard') }}" alt="avatar">
                                                    </div>
                                                    <span class="ms-3">{{ __('web/pages.user-profile.by') }} <a href="{{ route('author', $savedPost->admin) }}"
                                                            class="stretched-link text-reset btn-link">{{ $savedPost->admin->f_name }}</a></span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{ $saved_posts->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom-single') }}

                @else

                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center p-5">
                                <div class="mb-3">
                                    <i class="far fa-bookmark fa-3x text-muted"></i>
                                </div>
                                <h5 class="mb-2">{{ __('web/pages.user-profile.no_saved_posts') }}</h5>
                                @if ($user->id == auth()->id())    
                                <p class="text-muted mb-3">
                                    {{ __('web/pages.user-profile.saved_posts_desc') }}
                                </p>
                                <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                                    {{ __('web/pages.user-profile.view_latest_posts') }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>

                @endif
            @else
                <div class="col-12 text-center py-5">
                    <i class="fas fa-bookmark text-muted mb-2"></i>
                    <p class="text-muted mb-0 small">
                        {{ __('web/pages.user-profile.saved_private') }}
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>