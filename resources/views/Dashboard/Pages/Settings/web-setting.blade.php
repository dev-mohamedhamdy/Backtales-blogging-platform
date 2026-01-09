@extends('Dashboard.layout')
@section('main')
<!-- **************** MAIN CONTENT START **************** -->
<main>
	<!-- ======================= Post edit START -->
	<section class="py-4">
		<div class="container">
		<div class="row pb-4">
				<div class="col-12">
			<!-- Title -->
			<h1 class="mb-0 h2">Site Information</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<!-- Chart START -->
					<div class="card border h-100">
						<!-- Card body -->
						<div class="card-body">
				<form id="post-form" action="{{ route('setting.web.store') }}" method="POST" enctype="multipart/form-data">
				@csrf
				<!-- Main form -->
				<div class="row">
					<!-- Image -->
					<div class="col-12 mt-4 mb-2">
					<div class="mb-3">
						<div class="row align-items-center mb-2">

						<div class="col-sm-8 col-md-10 position-relative mb-3">
							<h6 class="my-2">Website Logo</h6>
							<label class="w-100" style="cursor:pointer;">
							<span>
								<input class="form-control stretched-link" 
									type="file" 
									name="logo" 
									id="image-input" 
									accept="image/*" 
									style="z-index: 1;">
							</span>
							</label>
							@error('logo')
								<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
									{{ $message }}
								</div>
							@enderror
						</div>
							<div class="col-4  mb-3">
							<div class="position-relative">
							<img id="preview-img" class="rounded" 
								src="{{ $webSetting->logo? asset('storage/Dashboard/assets/images/web-setting/'.$webSetting->logo) : asset('assets/images/logo.svg') }}" 
								alt="صورة المقال">
							<div class="position-absolute top-0 end-0 mt-n2 me-n2">
								<button class="btn btn-icon btn-xs btn-primary" type="button" id="trigger-upload">
								<i class="bi bi-pencil-square"></i>
								</button>
							</div>
							</div>
						</div>

						</div>
						<p class="small mb-0 mt-2"><b>Note:</b> Only JPG, JPEG, and PNG. Recommended size: 600×450px (4:3). Wide logos may be cropped. Use dark-colored text/logos to ensure compatibility with light mode.</p>
					</div>
					<div class="mb-3">
						<div class="row align-items-center mb-2">

						<div class="col-sm-8 col-md-10 position-relative mb-3">
							<h6 class="my-2">Website Logo Light</h6>
							<label class="w-100" style="cursor:pointer;">
							<span>
								<input class="form-control stretched-link" 
									type="file" 
									name="logo_light" 
									id="image-input-light" 
									accept="image/*" 
									style="z-index: 1;">
							</span>
							</label>
							@error('logo_light')
								<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
									{{ $message }}
								</div>
							@enderror
						</div>
							<div class="col-4  mb-3">
							<div class="position-relative bg-dark">
							<img id="preview-img-light" class="rounded" 
								src="{{ $webSetting->logo_light? asset('storage/Dashboard/assets/images/web-setting/'.$webSetting->logo_light) : asset('assets/images/logo-light.svg') }}" 
								alt="صورة المقال">
							<div class="position-absolute top-0 end-0 mt-n2 me-n2">
								<button type="button" class="btn btn-icon btn-xs btn-primary"  id="trigger-upload-light">
								<i class="bi bi-pencil-square"></i>
								</button>
							</div>
							</div>
						</div>

						</div>
						<p class="small mb-0 mt-2"><b>Note:</b> Only JPG, JPEG, and PNG. Recommended size: 600×450px (4:3). Wide logos may be cropped. Use white text/logos to ensure compatibility with dark mode.</p>
					</div>
					</div>

					<!-- Meta Description -->
					<div class="col-12">
					<div class="mb-0">
						<label class="form-label">Meta Description</label>
						<textarea class="form-control" name="meta_description" rows="3" placeholder="Add description">{{ old('meta_description') ?? $webSetting->meta_description }}</textarea>
					</div>
					@error('meta_description')
						<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
							{{ $message }}
						</div>
					@enderror
					</div>

					<!-- Meta Keywords -->
					<div class="col-12 mt-3">
					<div class="mb-0">
						<label class="form-label">Meta Keywords</label>
						<textarea class="form-control" rows="2" name="meta_keywords" placeholder="Add Keywords">{{ old('meta_keywords') ?? $webSetting->meta_keywords }}</textarea>
					</div>
					@error('meta_keywords')
						<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
							{{ $message }}
						</div>
					@enderror
					<p class="small mb-0 mt-2 mb-2"><b>Note:</b> Please separate each keyword with a comma (,). Do not use spaces or other symbols as separators.</p>
					</div>

					<!-- Web Description -->
					<div class="mb-3 mt-4">
					<label class="form-label" for="footer_description">Footer Description</label>
					<div class="input-group mb-0">
						<div class="input-group-text">
						<input class="form-check-input mt-0" name="is_footer_description" type="checkbox" @checked( old('is_footer_description') ?? $webSetting->is_footer_description)  aria-label="Checkbox for following text input">
						</div>
						<textarea type="text" name="footer_description" id="footer_description"  class="form-control" aria-label="Text input with checkbox">{{ old('footer_description') ?? $webSetting->footer_description }}</textarea>
					</div>
					@error('footer_description')
						<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
							{{ $message }}
						</div>
					@enderror
					</div>
					<!-- Facebook -->
					<div class="mb-3">
					<label class="form-label" for="facebook">Facebook</label>
					<div class="input-group mb-0">
						<div class="input-group-text">
						<input class="form-check-input mt-0" name="is_facebook" type="checkbox" @checked(old('is_facebook') ?? $webSetting->is_facebook)  aria-label="Checkbox for following text input">
						</div>
						<input type="text" name="facebook_url" id="facebook" value="{{ old('facebook_url') ?? $webSetting->facebook_url }}" class="form-control" aria-label="Text input with checkbox">
					</div>
					@error('facebook_url')
						<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
							{{ $message }}
						</div>
					@enderror
					</div>
					<!-- Twitter -->
					<div class="mt-0">
					<label class="form-label" for="twitter">Twitter</label>
					<div class="input-group mb-0">
						<div class="input-group-text">
						<input class="form-check-input mt-0" name="is_twitter" type="checkbox" @checked(old('is_twitter') ?? $webSetting->is_twitter)  aria-label="Checkbox for following text input">
						</div>
						<input type="text" id="twitter" name="twitter_url" value="{{ old('twitter_url') ?? $webSetting->twitter_url }}" class="form-control" aria-label="Text input with checkbox">
					</div>
					@error('twitter_url')
						<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
							{{ $message }}
						</div>
					@enderror
					</div>
					<!-- Linkedin -->
					<div class="mt-3">
					<label class="form-label" for="linkedin">Linkedin</label>
					<div class="input-group mb-0">
						<div class="input-group-text">
						<input class="form-check-input mt-0" name="is_linkedin" type="checkbox" @checked(old('is_linkedin') ?? $webSetting->is_linkedin)  aria-label="Checkbox for following text input">
						</div>
						<input type="text" id="linkedin" name="linkedin_url" value="{{ old('linkedin_url') ?? $webSetting->linkedin_url }}" class="form-control" aria-label="Text input with checkbox">
					</div>
					@error('linkedin_url')
						<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
							{{ $message }}
						</div>
					@enderror
					</div>
					<!-- Youtube -->
					<div class="mt-3">
					<label class="form-label" for="youtube">Youtube</label>
					<div class="input-group mb-0">
						<div class="input-group-text">
						<input class="form-check-input mt-0" name="is_youtube" type="checkbox" @checked(old('is_youtube') ?? $webSetting->is_youtube)  aria-label="Checkbox for following text input">
						</div>
						<input type="text" id="youtube" name="youtube_url" value="{{ old('youtube_url') ?? $webSetting->youtube_url }}" class="form-control" aria-label="Text input with checkbox">
					</div>
					@error('youtube_url')
						<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
							{{ $message }}
						</div>
					@enderror
					</div>

					<!-- Footer Copyright -->
					<div class="col-12">
					<div class="mb-3">
						<label class="form-label">Footer Copyright</label>
						<textarea class="form-control" rows="1" name="copyright" placeholder="Add description">{{ old('copyright') ?? $webSetting->copyright_text }}</textarea>
						@error('copyright')
							<div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
								{{ $message }} 
							</div>
						@enderror
					</div>
					</div>

					<!-- buttons -->
					<div class="col-md-12 text-start mt-3">
					<button class="btn btn-primary" type="submit">Save change</button>
					<a href="{{ route('admin.list') }}" class="btn btn-danger">Cansel</a>
					</div>
				</div>
				</form>
				<!-- Form END -->
						</div>
					</div>
					<!-- Chart END -->
				</div>
		</div>
		</div>
	</section>
	<!-- ======================= Post edit END -->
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
@endsection
<script src="{{ asset('assets/js/web-info.js') }}"></script>
@endsection

