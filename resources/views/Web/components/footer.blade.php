<!-- =======================
Footer START -->
<footer class="pb-0">
	<div class="container">
		<hr>
		<!-- Widgets START -->
		<div class="row pt-5 d-flex justify-content-between">
			<!-- Footer Widget -->
			<div class="col-md-6 col-lg-4 mb-4">
				<img class="light-mode-item" src="{{ $webSettings->logo ? asset('storage/dashboard/assets/images/web-setting/'.$webSettings->logo) : asset('assets/images/logo.svg') }}" alt="{{ __('dashboard/layout.header.logo') }}" alt="logo">			
				<img class="dark-mode-item" src="{{ $webSettings->logo_light ? asset('storage/dashboard/assets/images/web-setting/'.$webSettings->logo_light) : asset('assets/images/logo-light.svg') }}" alt="{{ __('dashboard/layout.header.logo') }}" alt="logo">
				<p class="mt-3">{{ $webSettings->footer_description }}</p>
				<div class="text-center text-lg-start">
					©{{ now()->year }} 
					<a href="{{ route('home') }}" class="text-reset btn-link">
					{{ $webSettings->copyright_text }}
					</a>. {{ __('dashboard/layout.footer.all_rights_reserved') }}
				</div>
			</div>

			<!-- Footer Widget -->
			<div class="col-md-6 col-lg-3 mb-4">
				<h5 class="mb-4">Navigation</h5>
				<div class="row">
					<div class="col-6">
						<ul class="nav flex-column" style="text-wrap: nowrap;">
							<li class="nav-item"><a class="nav-link" href="#">All Articles</a></li> <!-- all -->
							 <li class="nav-item"><a class="nav-link pt-0" href="#" style="text-wrap: nowrap;">Popular Articles</a></li> <!-- views -->
							<li class="nav-item"><a class="nav-link" href="#">Recent Posts</a></li><!-- liks -->
							<li class="nav-item"><a class="nav-link" href="#">Most Read</a></li><!-- read -->
						</ul>
					</div>
 					<div class="col-6">
						<ul class="nav flex-column">
							@foreach ($categories as $category)
							<li class="nav-item"><a class="nav-link" href="#">{{ $category->name }}</a></li>
							@endforeach
						</ul>
					</div>
				</div>
			</div>

			<!-- Footer Widget -->
			<div class="col-sm-6 col-lg-3 mb-4">
				<h5 class="mb-4">Browse by Tag</h5>
				@php
					$bg_tag = [
						'btn-primary-soft',
						'btn-warning-soft',
						'btn-danger-soft',
						'btn-info-soft',
						'btn-primary-soft',
						'btn-warning-soft',
						'btn-success-soft',
						'btn-danger-soft',
						'btn-info-soft',
					]
				@endphp
				<ul class="list-inline">
					@foreach ($tags as $tag)
					<li class="list-inline-item"><a href="{{ route('tag.page', $tag) }}" class="btn btn-sm {{ $bg_tag[$loop->index] }}">{{ ucfirst($tag->name) }}</a></li>
					@endforeach
				</ul>
			</div>

			<!-- Footer Widget -->
			<div class="col-sm-6 col-lg-2 mb-4">
				<h5 class="mb-4">Our Social handles</h5>
				<ul class="nav flex-column">
					@if ($webSettings->is_linkedin)
					<li class="nav-item"><a class="nav-link" href="{{ $webSettings->linkedin_url }}" target="_blank"><i class="fab fa-linkedin fa-fw me-2 text-linkedin"></i>Linkedin</a></li>
					@endif
					@if ($webSettings->is_facebook)
					<li class="nav-item"><a class="nav-link pt-0" href="{{ $webSettings->facebook_url }}" target="_blank"><i class="fab fa-facebook-square fa-fw me-2 text-facebook"></i>Facebook</a></li>
					@endif
					@if ($webSettings->is_twitter)
					<li class="nav-item"><a class="nav-link" href="{{ $webSettings->twitter_url }}" target="_blank"><i class="fab fa-twitter-square fa-fw me-2 text-twitter"></i>Twitter</a></li>
					@endif
					@if ($webSettings->is_youtube)
					<li class="nav-item"><a class="nav-link" href="{{ $webSettings->youtube_url }}" target="_blank"><i class="fab fa-youtube-square fa-fw me-2 text-youtube"></i>YouTube</a></li>
					@endif
				</ul>
			</div>
		</div>
		<!-- Widgets END -->
	</div>
</footer>
<!-- =======================
Footer END -->
<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short"></i></div>
<meta name="_token" content="{{ csrf_token() }}">
<meta name="track_pages_view" content="{{ route('track.page.view') }}">
<meta name="page_key" content="{{ request()->path() }}">
<meta name="live_search" content="{{ route('live.search') }}">