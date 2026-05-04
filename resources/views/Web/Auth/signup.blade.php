@extends('Web.layout')
@section('title', 'Create Your Account | ' . config('app.name'))
@section('description', 'Join us today! Sign up for a new account to explore our features and get started.')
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
                            <h2>Sign up to get started</h2>
                            <!-- Form START -->
                            <form class="mt-4" action="{{ route('user.signup.record') }}" method="POST">
                                @csrf
                                <!-- First & Last Name side by side -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="firstName">First name</label>
                                        <input name="f_name" value="{{ old('f_name') }}" type="text"
                                            class="form-control" id="firstName" placeholder="your first name">
                                        @error('f_name')
                                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="lastName">Last name</label>
                                        <input name="l_name" value="{{ old('l_name') }}" type="text"
                                            class="form-control" id="lastName" placeholder="your last name">
                                        @error('l_name')
                                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" for="exampleInputEmail1">Email address</label>
                                    <input type="text" name="email" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp" placeholder="E-mail" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <small id="emailHelp" class="form-text">We'll never share your email with anyone
                                        else.</small>
                                </div>
                                <!-- Password -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label" for="signupPassword">Password</label>
                                    <div class="input-group show_pass_container">
                                        <input type="password" name="password" class="form-control" id="signupPassword"
                                            placeholder="*********">
                                        <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <!-- Password -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label" for="signupConfirmPassword">Confirm Password</label>
                                    <div class="input-group show_pass_container">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            id="signupConfirmPassword" placeholder="*********">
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
                                    <label class="form-check-label" for="exampleCheck1">Remember me</label>
                                </div>
                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-success">Sign me up</button>
                                    </div>
                                    <div class="col-sm-8 text-sm-end">
                                        <span>Have an account? <a href="{{ route('user.signin') }}"><u>Sign
                                                    in</u></a></span>
                                    </div>
                                </div>
                            </form>
                            <!-- Form END -->
                            <hr>
                            <!-- Social-media btn -->
                            <div class="text-center">
                                <p>Sign up with your social network for quick access</p>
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
