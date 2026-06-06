@extends('Web.layout')
@section('title', __('web/auth.signin.sign_in_title') . ' | ' . config('app.name'))
@section('description', __('web/auth.signin.sign_in_desc'))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
        Inner intro START -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-10 col-lg-8 col-xl-6 mx-auto">
                        <div class="p-4 p-sm-5 bg-primary bg-opacity-10 rounded">
                            <h2>{{ __('web/auth.signin.sign_in_heading') }}</h2>
                            <!-- Form START -->
                            <form class="mt-4" action="{{ route('user.signin.record') }}" method="POST">
                                @csrf
                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" for="exampleInputEmail1">{{ __('web/auth.signin.email_address') }}</label>
                                    <input type="text" name="email" class="form-control" id="exampleInputEmail1"
                                        placeholder="{{ __('web/auth.signin.email_placeholder') }}" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password + Toggle -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label" for="signInPassword1">{{ __('web/auth.signin.password') }}</label>
                                    <div class="input-group show_pass_container">
                                        <input type="password" name="password" class="form-control" id="signInPassword1" placeholder="{{ __('web/auth.signin.password_placeholder') }}">
                                        <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    @error('web-limit')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3 form-check d-flex justify-content-between">
                                    <!-- Checkbox -->
                                    <div>
                                        <input type="checkbox" name="remember_me" @checked(old('remember_me'))
                                            class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">{{ __('web/auth.signin.keep_signed_in') }}</label>
                                    </div>
                                    <div>
                                        <a href="{{ route('reset.password.user.email') }}">
                                            {{ __('web/auth.signin.forgot_password') }}
                                        </a>
                                    </div>
                                </div>
                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-success">{{ __('web/auth.signin.sign_in_btn') }}</button>
                                    </div>
                                    <div class="col-sm-8 text-sm-end">
                                        <span>{{ __('web/auth.signin.no_account') }} <a href="{{ route('user.signup') }}"><u>{{ __('web/auth.signin.sign_up_link') }}</u></a></span>
                                    </div>
                                </div>
                            </form>
                            <!-- Form END -->
                            <hr>
                            <!-- Social-media btn -->
                            <div class="text-center">
                                <p>{{ __('web/auth.signin.social_sign_in') }}</p>
                                <ul class="list-unstyled d-sm-flex mt-3 justify-content-center">
                                    <li class="mx-2">
                                        <a href="{{ route('provider.redirect', 'facebook') }}"
                                            class="btn bg-facebook d-inline-block"><i class="fab fa-facebook-f me-2"></i>
                                            {{ __('web/auth.signin.facebook_sign_in') }}</a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="{{ route('provider.redirect', 'google') }}"
                                            class="btn bg-google d-inline-block"><i class="fab fa-google me-2"></i> 
                                            {{ __('web/auth.signin.google_sign_in') }}</a>
                                    </li>
                                </ul>
                                @error('user_banned')
                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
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
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
@endsection