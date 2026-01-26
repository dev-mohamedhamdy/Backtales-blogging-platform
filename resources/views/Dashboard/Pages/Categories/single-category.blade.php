@extends('Dashboard.layout')
@section('main')
<!-- **************** MAIN CONTENT START **************** -->
<main>

	<!-- =======================
	Main content START -->
	<section class="position-relative">
		<div class="container" data-sticky-container>
			<div class="row">
				<!-- Main Post START -->
				<div class="col-lg-12">
					<!-- Categorie Detail START -->
					<div class="mb-4">
						@php
							$categoriesLevels = categories_levels()
						@endphp
						<h1 class="display-4">{{ $category->name }}</h1>
						<span @class(['badge fs-6 mb-2', 
								'text-bg-info' => $categoriesLevels[$category->name] == 1,
								'bg-primary' => $categoriesLevels[$category->name] == 2,
								'text-bg-success' => $categoriesLevels[$category->name] == 3,
								'text-bg-warning' => $categoriesLevels[$category->name] == 4,
								'text-bg-danger' => $categoriesLevels[$category->name] == 5,
							])>
							{{ count($posts) }} {{ __('dashboard/categories.single-category.posts') }}
						</span>
						<p>{{ $category->description }}</p>
					</div>
					<!-- Categorie Detail END -->

					<div class="row gy-4">
						<!-- Card item START -->
						@foreach ($posts as $post)
						<div class="col-sm-6">
							<div class="card">
								<!-- Card img -->
								<div class="position-relative">
									<img class="card-img" src="{{ asset('storage/dashboard/assets/images/posts/'.$post->image) }}" alt="{{ __('dashboard/categories.single-category.post_image_alt') }}">
								</div>
								<div class="card-body px-0 pt-3">
									<h4 class="card-title">
										<a href="{{ route('post.single', $post) }}" class="btn-link text-reset fw-bold">{{ $post->title }}</a>
									</h4>
									<p class="card-text">{{ $post->description }}</p>

									<!-- Card info -->
									<ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
										<li class="nav-item">
											<div class="nav-link">
												<div class="d-flex align-items-center position-relative">
													<div class="avatar avatar-xs">
														<img src="{{ avatar_url($post->admin, 'dashboard') }}" class="rounded-circle" alt="{{ __('dashboard/categories.single-category.admin_avatar_alt') }}">
													</div>
													<span class="ms-3">
														{{ __('dashboard/categories.single-category.by') }} 
														<a href="{{ route('admin.details', $post->admin) }}" class="stretched-link text-reset btn-link">
															{{ $post->admin->f_name.' '.$post->admin->l_name }}
														</a>
													</span>
												</div>
											</div>
										</li>
										<li class="nav-item">
											{{ request()->is('en/dashboard/*') 
                                                ? \Carbon\Carbon::parse($post->created_at)->format('d M Y') 
                                                : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') 
                                            }}
										</li>
									</ul>
								</div>
							</div>
						</div>
						<!-- Card item END -->
						@endforeach

						<!-- Pagination START -->
						{{ $posts->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom-single') }}
						<!-- Pagination END -->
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
    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/sticky-js/sticky.min.js') }}"></script>
@endsection

