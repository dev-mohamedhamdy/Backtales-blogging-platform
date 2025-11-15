@extends('Dashboard.layout')
@section('main')
<!-- **************** MAIN CONTENT START **************** -->
<main>
    <!-- ======================= Author single START -->
    <section class="pb-4">
        <div class="container">
            <div class="row g-4 ">

                <div @class(['col-lg-8', 'm-auto col-lg-10' => true])>
                    <!-- Chart START -->
                    <div class="card border h-100">
                        <!-- Card header -->
                        <div class="card-header border-bottom d-flex justify-content-between align-items-center p-3">
                            <h5 class="card-header-title mb-0">About {{ $admin->role == 'owner' ? "Owner" : ($admin->role == 'admin' ? "Admin" : ($admin->role == 'writer' ? "Author" : "Request")) }}</h5>
                        </div>
                        
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="d-sm-flex justify-content-sm-between align-items-center mb-4">
                                <!-- Avatar detail -->
                                <div class="d-flex align-items-center">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-lg">
                                        <img class="avatar-img rounded-circle border border-white border-3 shadow" 
                                            @if ($admin->profile->avatar != null)
                                            src="{{ asset('storage/dashboard/assets/images/avatar/' . $admin->profile->avatar) }}" 
                                            @else
                                            src="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}"
                                            @endif
                                        alt="">
                                    </div>
                                    <!-- Info -->
                                    <div class="ms-3">
                                        <h5 class="mb-0">{{ $admin->f_name." ".$admin->l_name }}</h5>
                                        <p class="mb-0 small">{{ ucfirst($admin->role) }}{{ $admin->role == 'owner'?" of the Back Tales blog":($admin->role == 'admin' || $admin->role == 'writer'? " at the Back Tales blog" : " in progress") }}</p>
                                    </div>
                                </div>
                                <!-- Tags -->
                                <div class="d-flex mt-2 mt-sm-0">
                                    @if ($admin->setting->show_followers_count || auth()->guard("admin")->user()->role == "owner" || auth()->guard("admin")->user()->email == $admin->email)
                                        <h6 class="bg-danger py-2 px-3 text-white rounded">14K Follow</h6>
                                    @endif
                                    @if ($admin->setting->show_articals_count || auth()->guard("admin")->user()->role == "owner" || auth()->guard("admin")->user()->email == $admin->email)
                                        <h6 class="bg-info py-2 px-3 text-white rounded ms-2">856 Posts</h6>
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
                                            <span>Full Name:</span>
                                            <span class="h6 mb-0">{{ $admin->f_name." ".$admin->l_name }}</span>
                                        </li>
                                        @if ($admin->setting->show_email || auth()->guard("admin")->user()->role == "owner" || auth()->guard("admin")->user()->email == $admin->email)    
                                        <!-- Email ID -->
                                        <li class="list-group-item">
                                            <span>Email ID:</span>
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
                                                <span>State:</span>
                                                <span class="h6 mb-0">{{ $admin->profile->state }}</span>
                                            </li>
                                        @endif
                                        <!-- Joining Date -->
                                        <li class="list-group-item">
                                            <span>Joining Date:</span>
                                            <span class="h6 mb-0">{{ date("d M Y", strtotime($admin->created_at->toDateString())) }}</span>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Information item -->
                                <div class="col-12">
                                    <ul class="list-group list-group-borderless">
                                        @if ($admin->profile->personal_info)    
                                        <!-- Description -->
                                        <li class="list-group-item">
                                            <span>Description:</span>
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

                @if (false)
                    <div class="col-md-6 col-lg-4">
                        <!-- Popular blog START -->
                        <div class="card border h-100">
                            <!-- Card header -->
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">Popular blog this month</h5>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body p-3">

                                <div class="row">
                                    <!-- Blog item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                                <img class="w-60 rounded" src="assets/images/blog/1by1/01.jpg" alt="product">
                                            <div class="ms-3">
                                                <a href="#" class="h6 stretched-link">Dirty little secrets about the business industry</a>
                                                <p class="small mb-0"><i class="far fa-eye me-1"></i> 2344 Views</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">

                                    <!-- Blog item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                                <img class="w-60 rounded" src="assets/images/blog/1by1/02.jpg" alt="product">
                                            <div class="ms-3">
                                                <a href="#" class="h6 stretched-link">12 worst types of business accounts you follow on Twitter</a>
                                                <p class="small mb-0"><i class="far fa-eye me-1"></i> 4586 Views</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">

                                    <!-- Blog item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                                <img class="w-60 rounded" src="assets/images/blog/1by1/03.jpg" alt="product">
                                            <div class="ms-3">
                                                <a href="#" class="h6 stretched-link">Bad habits that people in the industry need to quit</a>
                                                <p class="small mb-0"><i class="far fa-eye me-1"></i> 3456 Views</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">

                                    <!-- Blog item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                                <img class="w-60 rounded" src="assets/images/blog/1by1/04.jpg" alt="product">
                                            <div class="ms-3">
                                                <a href="#" class="h6 stretched-link">7 common mistakes everyone makes while traveling</a>
                                                <p class="small mb-0"><i class="far fa-eye me-1"></i> 6586 Views</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                
                            </div>
                            <!-- Card body END -->

                            <!-- Card footer -->
                            <div class="card-footer border-top text-center p-3">
                                <a href="#">View all Posts</a>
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
                                <h5 class="card-header-title mb-0">Recent comments</h5>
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
                                                    <p class="small mb-0">by Joan</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">

                                    <!-- Comment item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                            <!-- Avatar -->
                                            <div class="avatar avatar-lg flex-shrink-0">
                                                <img class="avatar-img rounded-2" src="assets/images/avatar/08.jpg" alt="avatar">
                                            </div>
                                            <!-- Info -->
                                            <div class="ms-3">
                                                <p class="mb-1 h6 fw-normal"> <a class="stretched-link" href="#"> We focus a great deal on the understanding of behavioral.. </a></p>
                                                <div class="d-flex justify-content-between">
                                                    <p class="small mb-0">by Allen Smith</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">

                                    <!-- Comment item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                            <!-- Avatar -->
                                            <div class="avatar avatar-lg flex-shrink-0">
                                                <img class="avatar-img rounded-2" src="assets/images/avatar/04.jpg" alt="avatar">
                                            </div>
                                            <!-- Info -->
                                            <div class="ms-3">
                                                <p class="mb-1 h6 fw-normal"> <a class="stretched-link" href="#"> Supposing so be resolving breakfast am or perfectly.. </a></p>
                                                <div class="d-flex justify-content-between">
                                                    <p class="small mb-0">by Louis Ferguson</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <hr class="my-3">

                                    <!-- Comment item -->
                                    <div class="col-12">
                                        <div class="d-flex align-items-center position-relative">
                                            <!-- Avatar -->
                                            <div class="avatar avatar-lg flex-shrink-0">
                                                <img class="avatar-img rounded-2" src="assets/images/avatar/05.jpg" alt="avatar">
                                            </div>
                                            <!-- Info -->
                                            <div class="ms-3">
                                                <p class="mb-1 h6 fw-normal"> <a class="stretched-link" href="#"> Supposing so be resolving breakfast am or perfectly.. </a></p>
                                                <div class="d-flex justify-content-between">
                                                    <p class="small mb-0">by Joan Wallace</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Recent comment END -->
                    </div>
                @endif

                @if (false)
                    <div class="col-lg-8">
                        <!-- Chart START -->
                        <div class="card border h-100">
                            <!-- Card header -->
                            <div class="card-header p-3 border-bottom">
                                <h5 class="card-header-title mb-0">Monthly earning analytics</h5>
                            </div>
                                                <!-- Card body -->
                            <div class="card-body">
                                <!-- Apex chart -->
                                <div id="apexChartTrafficStats" class="mt-2" 
                                stats='[100, 401, 305, 501, 409]'
                                months='["Jan", "Feb", "Mar", "Apr", "May" ]'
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
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js') }}"></script>

@endsection

