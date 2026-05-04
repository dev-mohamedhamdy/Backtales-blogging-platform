@extends('Web.layout')
@section('title', 'Sign In | ' . config('app.name'))
@section('description', 'Login to your account to access your dashboard, settings, and personalized experience.')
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
                            <h2>Sign in to your account</h2>
                            <!-- Form START -->
                            <form class="mt-4" action="{{ route('user.signin.record') }}" method="POST">
                                @csrf
                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" for="exampleInputEmail1">Email address</label>
                                    <input type="text" name="email" class="form-control" id="exampleInputEmail1"
                                        placeholder="E-mail" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password + Toggle -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label" for="signInPassword1">Password</label>
                                    <div class="input-group show_pass_container">
                                        <input type="password" name="password" class="form-control" id="signInPassword1"
                                            placeholder="*********">
                                        <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                    </div>
                                    @error('password')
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
                                        <label class="form-check-label" for="exampleCheck1">Keep me signed in</label>
                                    </div>
                                    <div>
                                        <a href="{{ route('reset.password.user.email') }}">
                                            Forgot your password?
                                        </a>
                                    </div>
                                </div>
                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-success">Sign me in</button>
                                    </div>
                                    <div class="col-sm-8 text-sm-end">
                                        <span>Don't have an account? <a href="{{ route('user.signup') }}"><u>Sign
                                                    up</u></a></span>
                                    </div>
                                </div>
                            </form>
                            <!-- Form END -->
                            <hr>
                            <!-- Social-media btn -->
                            <div class="text-center">
                                <p>Sign in with your social network for quick access</p>
                                <ul class="list-unstyled d-sm-flex mt-3 justify-content-center">
                                    <li class="mx-2">
                                        <a href="{{ route('provider.redirect', 'facebook') }}"
                                            class="btn bg-facebook d-inline-block"><i class="fab fa-facebook-f me-2"></i>
                                            Sign up with Facebook</a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="{{ route('provider.redirect', 'google') }}"
                                            class="btn bg-google d-inline-block"><i class="fab fa-google me-2"></i> Sign up
                                            with google</a>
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
