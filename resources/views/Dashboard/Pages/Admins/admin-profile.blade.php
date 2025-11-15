@extends('Dashboard.layout')
@section('main')

<!-- **************** MAIN CONTENT START **************** -->
<main>

	<!-- ======================= Inner intro START -->
	<section class="pt-4">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<!-- Author info START -->
					<div class="profile_card bg-primary bg-opacity-10 d-md-flex p-3 p-sm-4 my-3 text-center text-md-start rounded ">
						<a href="{{ route('admin.profile.settings') }}" class="btn btn-xs btn-primary-soft btn_pofile_setting" >Settings</a>
						<!-- Avatar -->
						<div class="me-0 me-md-4">
							<div class="avatar avatar-xxl">
								<img class="avatar-img rounded-circle"
                                    @if ($admin->profile->avatar != null)
                                    src="{{ asset('storage/dashboard/assets/images/avatar/' . $admin->profile->avatar) }}" 
                                    @else
                                    src="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}"
                                    @endif
								alt="avatar" />
							</div>
							<!-- Post count -->
							<div class="text-center mt-n3 position-relative">
								<span class="badge bg-danger fs-6">{{ ucfirst($admin->role) }} <i class="bi bi-person-circle"></i></span>
							</div>
						</div>
						<!-- Info -->
						<div>
							<h2 class="m-0">{{ $admin->f_name." ".$admin->l_name }}</h2>
                            @if ($admin->profile->state)    
                                <ul class="list-inline">
                                    <li class="list-inline-item">
                                        <i class="bi bi-geo-alt me-1"></i> {{ $admin->profile->state }}
                                    </li>
                                </ul>
                            @endif
							@if ($admin->profile->personal_info)    
                                <p class="my-2">
                                    {{ $admin->profile->personal_info }}
                                </p>
                            @endif
							<!-- Social icons -->
							<ul class="nav justify-content-center justify-content-md-start">
                                @if ($admin->profile->facebook_url)
								<li class="nav-item">
									<a class="nav-link ps-0 pe-2 fs-5" target="_blank" href="{{ $admin->profile->facebook_url }}"><i class="fab fa-facebook-square"></i></a>
								</li>
                                @endif
                                @if ($admin->profile->twitter_url)
								<li class="nav-item">
									<a class="nav-link px-2 fs-5" target="_blank" href="{{ $admin->profile->twitter_url }}"><i class="fab fa-twitter-square"></i></a>
								</li>
                                @endif
                                @if ($admin->profile->linkedin_url)
								<li class="nav-item">
									<a class="nav-link px-2 fs-5" target="_blank" href="{{ $admin->profile->linkedin_url }}"><i class="fab fa-linkedin"></i></a>
								</li>
                                @endif
							</ul>
						</div>
					</div>
					<!-- Author info END -->
				</div>
			</div>
		</div>
	</section>
	<!-- ======================= Inner intro END -->

    <!-- =======================
    Main content START -->
    <section class="position-relative pt-0">
        <div class="container">
            <div class="row">
        <div class="col-12 mb-3">
            <h2>The Latest from Louis Ferguson</h2>
        </div>
                <!-- Main Post START -->
                <div class="col-12">
                    <div class="row gy-4">
                        <!-- Card item START -->
                        @if (false)    
                        <div class="col-sm-6 col-lg-4">
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/blog/4by3/13.jpg" alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-primary mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>Sports</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a href="post-single-3.html" class="btn-link text-reset fw-bold">Around the web: 20 fabulous infographics about business</a></h4>
                                    <p class="card-text">Projection favorable Mrs can be projecting own. Thirty it matter enable become admire in giving. See resolved goodness felicity shy civility domestic had but.</p>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <div class="avatar avatar-xs">
                                                        <img class="avatar-img rounded-circle" src="assets/images/avatar/04.jpg" alt="avatar">
                                                    </div>
                                                    <span class="ms-3">by <a href="#" class="stretched-link text-reset btn-link">Billy</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">Dec 29, 2022</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endif
                        <!-- Card item END -->
                        <!-- Card item START -->
                        @if (false)    
                        <div class="col-sm-6 col-lg-4">
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/blog/4by3/12.jpg" alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay Top -->
                                        <div class="w-100 mb-auto d-flex justify-content-end">
                                            <div class="text-end ms-auto">
                                                <!-- Card format icon -->
                                                <div class="icon-md bg-white bg-opacity-10 bg-blur text-white rounded-circle" title="This post has audio"><i class="fas fa-volume-up"></i></div>
                                            </div>
                                        </div>
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge text-bg-info mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>Marketing</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a href="post-single-3.html" class="btn-link text-reset fw-bold">7 common mistakes everyone makes while traveling</a></h4>
                                    <p class="card-text">Drawings offended yet answered Jennings perceive laughing six did far. Rooms oh fully taken by worse do. Points afraid but may end law lasted. </p>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <div class="avatar avatar-xs">
                                                        <img class="avatar-img rounded-circle" src="assets/images/avatar/05.jpg" alt="avatar">
                                                    </div>
                                                    <span class="ms-3">by <a href="#" class="stretched-link text-reset btn-link">Jacqueline</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">Nov 11, 2022</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endif
                        <!-- Card item END -->
                        <!-- Card item START -->
                        @if (false)    
                        <div class="col-sm-6 col-lg-4">
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/blog/4by3/11.jpg" alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge text-bg-danger mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>Photography</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a href="post-single-3.html" class="btn-link text-reset fw-bold">5 investment doubts you should clarify</a></h4>
                                    <p class="card-text">Was out laughter raptures returned outweigh. Luckily cheered colonel I do we attack highest enabled. Tried law yet style child. The bore of true of no be deal.</p>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <div class="avatar avatar-xs">
                                                        <img class="avatar-img rounded-circle" src="assets/images/avatar/06.jpg" alt="avatar">
                                                    </div>
                                                    <span class="ms-3">by <a href="#" class="stretched-link text-reset btn-link">Carolyn</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">Sep 01, 2022</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endif
                        <!-- Card item END -->
                        <!-- Load more START -->
                        <div class="col-12 text-center mt-5">
                            <button type="button" class="btn btn-primary-soft">Load more post <i class="bi bi-arrow-down-circle ms-2 align-middle"></i></button>
                        </div>
                        <!-- Load more END -->
                    </div>
                </div>
                <!-- Main Post END -->
            </div> <!-- Row end -->
        </div>
    </section>
    <!-- =======================
    Main content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
    JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection

