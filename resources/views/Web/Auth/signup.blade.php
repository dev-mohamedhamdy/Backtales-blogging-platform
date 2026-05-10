@extends('Web.layout')
@section('title', __('web/auth.signup.sign_up_title') . ' | ' . config('app.name'))
@section('description', __('web/auth.signup.sign_up_desc'))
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
                            <h2>{{ __('web/auth.signup.sign_up_heading') }}</h2>
                            <!-- Form START -->
                            <form class="mt-4" action="{{ route('user.signup.record') }}" method="POST">
                                @csrf
                                <!-- First & Last Name side by side -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="firstName">{{ __('web/auth.signup.first_name') }}</label>
                                        <input name="f_name" value="{{ old('f_name') }}" type="text"
                                            class="form-control" id="firstName" placeholder="{{ __('web/auth.signup.first_name_placeholder') }}">
                                        @error('f_name')
                                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="lastName">{{ __('web/auth.signup.last_name') }}</label>
                                        <input name="l_name" value="{{ old('l_name') }}" type="text"
                                            class="form-control" id="lastName" placeholder="{{ __('web/auth.signup.last_name_placeholder') }}">
                                        @error('l_name')
                                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" for="exampleInputEmail1">{{ __('web/auth.signup.email_address') }}</label>
                                    <input type="text" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="{{ __('web/auth.signup.email_placeholder') }}" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <small id="emailHelp" class="form-text">{{ __('web/auth.signup.email_help') }}</small>
                                </div>
                                <!-- Password -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label" for="signupPassword">{{ __('web/auth.signup.password') }}</label>
                                    <div class="input-group show_pass_container">
                                        <input type="password" name="password" class="form-control" id="signupPassword" placeholder="{{ __('web/auth.signup.password_placeholder') }}">
                                        <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <!-- Confirm Password -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label" for="signupConfirmPassword">{{ __('web/auth.signup.confirm_password') }}</label>
                                    <div class="input-group show_pass_container">
                                        <input type="password" name="password_confirmation" class="form-control" id="signupConfirmPassword" placeholder="{{ __('web/auth.signup.confirm_password_placeholder') }}">
                                        <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <!-- Checkbox -->
                                <div class="mb-3 form-check">
                                    <input type="checkbox" @checked(old('remember_me')) name="remember_me"
                                        class="form-check-input" id="exampleCheck1">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('web/auth.signup.remember_me') }}</label>
                                </div>
                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-success">{{ __('web/auth.signup.sign_up_btn') }}</button>
                                    </div>
                                    <div class="col-sm-8 text-sm-end">
                                        <span>{{ __('web/auth.signup.have_account') }} <a href="{{ route('user.signin') }}"><u>{{ __('web/auth.signup.sign_in_link') }}</u></a></span>
                                    </div>
                                </div>
                            </form>
                            <!-- Form END -->
                            <hr>
                            <!-- Social-media btn -->
                            <div class="text-center">
                                <p>{{ __('web/auth.signup.social_sign_up') }}</p>
                                <ul class="list-unstyled d-sm-flex mt-3 justify-content-center">
                                    <li class="mx-2">
                                        <a href="{{ route('provider.redirect', 'facebook') }}"
                                            class="btn bg-facebook d-inline-block"><i class="fab fa-facebook-f me-2"></i>
                                            {{ __('web/auth.signup.facebook_sign_up') }}</a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="{{ route('provider.redirect', 'google') }}"
                                            class="btn bg-google d-inline-block"><i class="fab fa-google me-2"></i> 
                                            {{ __('web/auth.signup.google_sign_up') }}</a>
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