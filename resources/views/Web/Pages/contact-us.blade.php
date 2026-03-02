@extends('Web.layout')
@section('main')
<!-- **************** MAIN CONTENT START **************** -->
<main>

	<!-- =======================
	Inner intro START -->
	<section>
		<div class="container">
			<div class="row">
		<div class="col-md-9 mx-auto text-center">
			<h1 class="display-4">Contact us</h1>   
		</div>
		</div>
		</div>
	</section>
	<!-- =======================
	Inner intro END -->

	<!-- =======================
	Contact info START -->
	<section class="pt-4">
		<div class="container">
			<div class="row">
		<div class="col-xl-9 mx-auto">
            @if ($contactUsData->map_path)
			    <iframe class="w-100 h-300 grayscale" src="{{ $contactUsData->map_path }}" height="500" style="border:0;" aria-hidden="false" tabindex="0"></iframe>	
            @endif
			
			<div class="row mt-5 ql-editor post-content">
			{!! $contactUsData->contact_text !!}
			</div>
			
			<hr class="my-5">
			
			<div class="row">
			<div class="col-12">
			<h2>Contact us</h2>
			<p>Please fill in the form below and we will contact you very soon. Your email address will not be published.</p>
			<!-- Form START -->
			<form class="contact-form" id="contact-form" name="contactform" method="POST">
				<!-- Main form -->
				<div class="row">
				<div class="col-md-6">
					<!-- name -->
					<div class="mb-3">
					<input required id="con-name" name="name" type="text" class="form-control" placeholder="Name">
					</div>
				</div>
				<div class="col-md-6">
					<!-- email -->
					<div class="mb-3">
					<input required id="con-email" name="email" type="text" class="form-control" placeholder="E-mail">
					</div>
				</div>
				<div class="col-md-12">
					<!-- Subject -->
					<div class="mb-3">
					<input required id="con-subject" name="subject" type="text" class="form-control" placeholder="Subject">
					</div>
				</div>
				<div class="col-md-12">
					<!-- Message -->
					<div class="mb-3">
					<textarea required id="con-message" name="message" cols="40" rows="6" class="form-control" placeholder="Message"></textarea>
					</div>
				</div>
				<!-- submit button -->
				<div class="col-md-12 text-start"><button class="btn btn-primary w-100" type="submit">Send Message</button></div>
				</div>
			</form>
					<!-- Form END -->
			</div>
			</div>
		</div>  <!-- Col END -->
		</div>
	</div>
	</section>
	<!-- =======================
	Contact info END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
@endsection
