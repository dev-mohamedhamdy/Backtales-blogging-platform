@extends('Dashboard.layout')
@section('main')
<!-- **************** MAIN CONTENT START **************** -->
<main>
    <!-- ======================= Author single START -->
    <section class="pb-4">
        <div class="container">
            <div class="row g-4 ">
                <div @class(['col-lg-8', 'm-auto col-lg-10' => count($popularPosts) == 0])>
                    <!-- Chart START -->
                    <div class="card border h-100">
                        <!-- Card header -->
                        <div class="card-header border-bottom d-flex justify-content-between align-items-center p-3">
                            <h5 class="card-header-title mb-0">About {{ $admin->role == 'owner' ? __('dashboard/admins.admin-roles.owner') : ($admin->role == 'admin' ? __('dashboard/admins.admin-roles.admin') : ($admin->role == 'writer' ? __('dashboard/admins.admin-roles.writer') : __('dashboard/admins.admin-roles.request') )) }}</h5>
                        </div>
                        
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="d-sm-flex justify-content-sm-between align-items-center mb-4">
                                <!-- Avatar detail -->
                                <div class="d-flex align-items-center">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-lg">
										<img
										src="{{ avatar_url($admin, 'dashboard') }}"
										class="rounded-circle"
										alt="avatar">
                                    </div>
                                    <!-- Info -->
                                    <div class="ms-3">
                                        <h5 class="mb-0">{{ $admin->f_name." ".$admin->l_name }}</h5>
                                        <p class="mb-0 small">{{  __("dashboard/admins.admin-roles.".$admin->role)  }}{{ $admin->role == 'owner'? __('dashboard/admins.admin-roles.owner-title') :($admin->role == 'admin' || $admin->role == 'writer'?  __('dashboard/admins.admin-roles.admin-writer-title')  : __('dashboard/admins.admin-roles.request-title')) }}</p>
                                    </div>
                                </div>
                                <!-- Tags -->
                                <div class="d-flex mt-2 mt-sm-0">
                                    @if ($admin->setting->show_followers_count || auth()->guard("admin")->user()->role == "owner" || auth()->guard("admin")->user()->email == $admin->email)
                                        <h6 class="bg-danger py-2 px-3 text-white rounded">14K{{ __('dashboard/admins.admin-details.follow') }}</h6>
                                    @endif
                                    @if ($admin->setting->show_articals_count || auth()->guard("admin")->user()->role == "owner" || auth()->guard("admin")->user()->email == $admin->email)
                                        <h6 class="bg-info py-2 px-3 text-white rounded ms-2">856{{ __('dashboard/admins.admin-details.posts') }}</h6>
                                    @endif
                                </div>
                            </div>

                            <!-- Information START -->
                            <div class="row">
                                <!-- Information item -->
                                <div class="col-md-6">
                                    <ul class="list-group list-group-borderless">

                                        <!-- Full Name -->
                                        <li class="list-group-item">
                                            <span>{{ __('dashboard/admins.admin-details.full-name') }}</span>
                                            <span class="h6 mb-0">{{ $admin->f_name." ".$admin->l_name }}</span>
                                        </li>
                                        @if ($admin->setting->show_email || auth()->guard("admin")->user()->role == "owner" || auth()->guard("admin")->user()->email == $admin->email)    
                                        <!-- Email ID -->
                                        <li class="list-group-item">
                                            <span>{{ __('dashboard/admins.admin-details.email-id') }}</span>
                                            <span class="h6 mb-0">{{ $admin->email }}</span>
                                        </li>
                                        @endif
                                    </ul>
                                </div>

                                <!-- Information item -->
                                <div class="col-md-6">
                                    <ul class="list-group list-group-borderless">

                                        <!-- state -->
                                        @if ($admin->profile->state) 
                                            <li class="list-group-item">
                                                <span>{{ __('dashboard/admins.admin-details.state') }}</span>
                                                <span class="h6 mb-0">{{ $admin->profile->state }}</span>
                                            </li>
                                        @endif
                                        <!-- Joining Date -->
                                        <li class="list-group-item">
                                            <span>{{ __('dashboard/admins.admin-details.date') }}</span>
                                            <span class="h6 mb-0">
                                                {{ 
                                                    request()->is('en/dashboard/*') 
                                                    ? \Carbon\Carbon::parse($admin->created_at)->format('d M Y') 
                                                    : \Carbon\Carbon::parse($admin->created_at)->translatedFormat('d M Y') 
                                                }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Information item -->
                                <div class="col-12">
                                    <ul class="list-group list-group-borderless">
                                        @if ($admin->profile->personal_info)    
                                        <!-- Description -->
                                        <li class="list-group-item">
                                            <span>{{ __('dashboard/admins.admin-details.description') }}</span>
                                            <p class="h6 mb-0">{{ $admin->profile->personal_info }}</p>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <!-- Information END -->
                        </div>
                    </div>
                    <!-- Chart END -->
                </div>

                @if (! count($popularPosts) == 0)
                    <div class="col-md-6 col-lg-4">
                        <!-- Popular blog START -->
                        <div class="card border h-100">
                            <!-- Card header -->
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('dashboard/admins.admin-details.popular-blog') }}</h5>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body p-3">

                                <div class="row">
                                    @foreach ($popularPosts as $post)                                        
                                    <!-- Blog item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                                <img class="w-60 rounded" src="{{ asset('storage/dashboard/assets/images/posts/'.$post->image) }}" alt="product">
                                            <div class="ms-3">
                                                <a href="#" class="h6 stretched-link">{{ $post->title }}</a>
                                                <p class="small mb-0"><i class="far fa-eye me-1"></i> {{ number_short($post->views_count) }}{{ __('dashboard/admins.admin-details.views') }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">
                                    @endforeach
                                </div>
                                
                            </div>
                            <!-- Card body END -->

                            <!-- Card footer -->
                            <div class="card-footer border-top text-center p-3">
                                <a href="{{ route('post.list', ['search' => $post->admin->f_name.' '.$post->admin->l_name]) }}">{{ __('dashboard/buttons.view-all-posts') }}</a>
                            </div>

                        </div>
                        <!-- Popular blog END -->
                    </div>
                @endif

                @if (false)
                    <div class="col-md-6 col-lg-4">
                        <!-- Recent comment START -->
                        <div class="card border h-100">
                            <!-- Card header -->
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('dashboard/admins.admin-details.recent-comments') }}</h5>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body p-3">

                                <div class="row">
                                    <!-- Comment item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                            <!-- Avatar -->
                                            <div class="avatar avatar-lg flex-shrink-0">
                                                <img class="avatar-img rounded-2" src="assets/images/avatar/06.jpg" alt="avatar">
                                            </div>
                                            <!-- Info -->
                                            <div class="ms-3">
                                                <p class="mb-1 h6 fw-normal"> <a class="stretched-link" href="#"> Supposing so be resolving breakfast am or perfectly.. </a></p>
                                                <div class="d-flex justify-content-between">
                                                    <p class="small mb-0">{{ __('dashboard/admins.admin-general.by') }}Joan</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">
                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Recent comment END -->
                    </div>
                @endif

                @if (! count($popularPosts) == 0)
                    <div class="col-lg-8">
                        <!-- Chart START -->
                        <div class="card border h-100">
                            <!-- Card header -->
                            <div class="card-header p-3 border-bottom">
                                <h5 class="card-header-title mb-0">{{ __('dashboard/admins.admin-details.monthly-earning') }}</h5>
                            </div>
                            <!-- Card body -->
                            <div class="card-body">
                                <!-- Apex chart -->
                                <div id="apexChartTrafficStats" class="mt-2" 
                                stats='[100, 401, 305, 501, 409]'
                                @if (request()->is('en/dashboard/*'))
                                months="{{ json_encode(["Jan", "Feb", "Mar", "Apr", "May" ]) }}"
                                @else
                                months="{{ json_encode(translateMonthsToArabic(["Jan", "Feb", "Mar", "Apr", "May" ])) }}"
                                @endif
                                ></div>
                            </div>

                            <!-- Apex chart -->
                            <div id="apexChartTrafficStats" class="mt-2"></div>
                                </div>
                            </div>
                            <!-- Chart END -->
                        </div>
                    </div>
                @endif
            </div>
    </section>
    <!-- ======================= Author single END -->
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

