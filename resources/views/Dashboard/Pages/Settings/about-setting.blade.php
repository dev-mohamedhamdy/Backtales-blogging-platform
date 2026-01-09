@extends('Dashboard.layout')
@section('main')
<!-- **************** MAIN CONTENT START **************** -->
<main>
	<!-- ======================= Inner intro START -->
	<section class="pt-4">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="card bg-dark-overlay-4 overflow-hidden card-bg-scale h-400 text-center"
						style="background-image:url({{ asset('assets/images/blog/16by9/09.jpg') }}); background-position: center left; background-size: cover;">
						<!-- Card Image overlay -->
						<div class="card-img-overlay d-flex align-items-center p-3 p-sm-4">
							<div class="w-100 my-auto">
								<h1 class="text-white display-4">About us</h1>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- ======================= Inner intro END -->

	<!-- ======================= About START -->
	<section class="pt-4 pb-0">
		<div class="container">
			<div class="row">
				<div class="col-xl-9 mx-auto">
					<!-- Paragraph START -->
					<div class="parahraph">
						<!-- Form START -->
						<form id="post-form" action="{{ route('setting.about.store') }}" method="POST">
						@csrf
						<!-- Main form -->
						<div class="row mt-5">
							<div class="col-12 mb-5 mb-sm-0">
								<ul class="nav nav-pills mb-3 justify-content-start" id="pills-tab" role="tablist">
									<li class="nav-item position-relative" role="presentation">
									@error('*.en')
										<span class="notif-badge animation-blink"></span>
									@enderror
									<button class="nav-link active" id="pills-one-tab" data-bs-toggle="pill" data-bs-target="#pills-one" type="button" role="tab">
										English 
									</button>
									</li>
									<li class="nav-item position-relative" role="presentation">
									@error('*.ar')
										<span class="notif-badge animation-blink"></span>
									@enderror
									<button class="nav-link" id="pills-two-tab" data-bs-toggle="pill" data-bs-target="#pills-two" type="button" role="tab">
										Arabic
									</button>
									</li>
								</ul>
								<div class="tab-content border p-3 rounded bg-light" id="pills-tabContent">	
									<!-- English -->
									<div class="tab-pane fade show active" id="pills-one" role="tabpanel">
										<!-- Main toolbar -->
										<div class="col-md-12">
										<!-- Subject -->
										<div class="mb-3">
											<label class="form-label">Post body</label>

											<!-- Editor toolbar -->
											<div class="bg-light border border-bottom-0 rounded-top p-0 m-0" id="quilltoolbar">
											<!-- js -->
											</div>
											<!-- Main editor -->
											<div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"  id="quilleditor-en">
												{!! old('story.en') ?? $aboutSetting->getTranslation('story', 'en') !!}
											</div>


											<!-- Hidden input to hold content -->
											<input type="hidden" name="story[en]" id="hidden-input-en" />
											@error('story.en')                                    
												<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
													{{ $message }}
												</div>
											@enderror
										</div>
										</div>
									</div>
									<!-- Arabic -->
									<div class="tab-pane fade" id="pills-two" role="tabpanel">
										<!-- Main toolbar -->
										<div class="col-md-12">
										<!-- Subject -->
										<div class="mb-3">
											<label class="form-label">Post body</label>

											<!-- Editor toolbar -->
											<div class="bg-light border border-bottom-0 rounded-top p-0 m-0" id="quilltoolbar">
											<!-- js -->
											</div>
											<!-- Main editor -->
											<div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"  id="quilleditor-ar">
												{!! old('story.ar') ?? $aboutSetting->getTranslation('story', 'ar') !!}
											</div>
											<!-- Hidden input to hold content -->
											<input type="hidden" name="story[ar]" id="hidden-input-ar" />
											@error('story.ar')                                    
												<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
													{{ $message }}
												</div>
											@enderror
										</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- buttons -->
						<div class="col-md-12 text-start mt-3">
							<button class="btn btn-primary w-100" type="submit">
								Update Information
							</button>
						</div>
						</form>
						<!-- Form END -->
					</div>
					<!-- Paragraph END -->

					<!-- Team START -->
					<h3 class="mb-3 mt-5">Our team</h3>
					<div class="container-fluid mb-2">
						<div class="alert alert-info mb-0 " role="alert">
							To display team members, edit an admin and check 'Display as part of the team'.
						</div>
					</div>
					<div class="row g-4">
						<div class="tiny-slider arrow-hover arrow-dark arrow-blur arrow-round">
						<div class="tiny-slider-inner"
						data-autoplay="true"
						data-hoverpause="true"
						data-gutter="24"
						data-arrow="false"
						data-dots="false"
						data-items-xl="4" 
						data-items-lg="4" 
						data-items-md="3" 
						data-items-sm="2" 
						data-items-xs="1"
						>
							@foreach ($adminsTeam as $admin)	
							<!-- Team item-->
							<div class="col-sm-6 col-lg-3">
								<div class="text-center">
									<!-- Avatar img -->
									<div class="avatar avatar-xxl mb-2">
										<img class="avatar-img rounded-circle" src="{{ avatar_url($admin, 'dashboard') }}"
											alt="avatar">
									</div>
									<h5>{{ $admin->f_name.' '.$admin->l_name }}</h5>
									<p class="m-0">{{ ucfirst($admin->role) }}{{ $admin->role == 'owner'?" of the Back Tales blog":($admin->role == 'admin' || $admin->role == 'writer'? " at the Back Tales blog" : " in progress") }}</p>
									<ul class="nav justify-content-center">
										@if ($admin->profile->facebook_url)
										<li class="nav-item">
											<a class="nav-link px-2 fs-5" target="_blank" href="{{ $admin->profile->facebook_url }}"><i class="bi bi-facebook"></i></a>
										</li>
										@endif
										@if ($admin->profile->twitter_url)
										<li class="nav-item">
											<a class="nav-link px-2 fs-5" target="_blank" href="{{ $admin->profile->twitter_url }}"><i class="bi bi-twitter"></i></a>
										</li>
										@endif
										@if ($admin->profile->linkedin_url)
										<li class="nav-item">
											<a class="nav-link px-2 fs-5" target="_blank" href="{{ $admin->profile->linkedin_url }}"><i class="bi bi-linkedin"></i></a>
										</li>
										@endif
									</ul>
								</div>
							</div>
							@endforeach
						</div>
					</div>
					<!-- Team END -->
				</div> <!-- Col END -->
			</div>
		</div>
	</section>
	<!-- ======================= About END -->
</main>
<!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
  <!-- ======================= JS libraries, plugins and custom scripts -->

  <!-- Bootstrap JS -->
  
  <!-- Vendors -->
@section('first-scripts')
  <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
  <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
    @if (request()->segment(1) == 'en')
    <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider.js') }}"></script>
  @else
    <script src="{{ asset('assets/vendor/tiny-slider/tiny-slider-rtl.js') }}"></script>
  @endif
@endsection
<script src="{{ asset('assets/js/about-us-setting.js') }}"></script>
@endsection

