@extends('Dashboard.layout')
@section('title', 'Enter your email | Dashboard')
@section('description', 'Enter your registered email address to receive a secure password reset link and regain access to your account.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
        Inner intro START -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-10 col-lg-8 col-xl-6 mx-auto">
                        <div class="bg-primary bg-opacity-10 rounded p-4 p-sm-5">

                            <h2>{{ __('auth.reset-password-email-form.title') }}</h2>

                            <!-- Form START -->
                            <form class="mt-4" method="POST" action="{{ route('reset.password.email.process') }}">
                                @csrf

                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" for="exampleInputEmail1">
                                        {{ __('auth.reset-password-email-form.email_label') }}
                                    </label>
                                    <input name="email" value="{{ old('email') }}" type="text" class="form-control"
                                        id="exampleInputEmail1" aria-describedby="emailHelp"
                                        placeholder="{{ __('auth.reset-password-email-form.email_placeholder') }}">
                                    @error('email')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <small id="emailHelp" class="form-text">
                                        {{ __('auth.reset-password-email-form.email_hint') }}</small>
                                </div>

                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-12 mt-3">
                                        <button type="submit"
                                            class="btn btn-success col-12">{{ __('dashboard/buttons.submit_btn') }}</button>
                                    </div>
                                </div>
                            </form>
                            <!-- Form END -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
        Inner intro END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
        JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

@endsection
