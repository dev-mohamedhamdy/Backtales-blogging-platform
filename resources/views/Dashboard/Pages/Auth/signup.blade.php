@extends('Dashboard.layout')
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
                        <h2>Sign Up to Manage the System </h2>
                        <!-- Form START -->
                        <form class="mt-4" method="POST" action="{{ route('signup.record') }}">
                            @csrf

                            <!-- First & Last Name side by side -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="firstName">First Name</label>
                                    <input name="f_name" value="{{ old('f_name') }}" type="text" class="form-control" id="firstName" placeholder="First Name">
                                    @error('f_name')                                    
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="lastName">Last Name</label>
                                    <input name="l_name" value="{{ old('l_name') }}" type="text" class="form-control" id="lastName" placeholder="Last Name">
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
                                <input name="email" value="{{ old('email') }}" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="E-mail">
                                @error('email')                                    
                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                                <small id="emailHelp" class="form-text">We'll never share your email with anyone else.</small>
                            </div>

                            <!-- Password -->
                            <div class="mb-3 position-relative">
                                <label class="form-label" for="signupPassword">Password</label>
                                <div class="input-group show_pass_container">
                                    <input name="password" type="password" class="form-control" id="signupPassword" placeholder="*********">
                                    <i class="bi bi-eye btn_show_pass toggle-password" onclick="togglePassword()" tabindex="-1"></i>
                                </div>
                                @error('password')                                    
                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3 position-relative">
                                <label class="form-label" for="signupConfirmPassword">Confirm Password</label>
                                <div class="input-group show_pass_container">
                                    <input name="password_confirmation" type="password" class="form-control" id="signupConfirmPassword" placeholder="*********">
                                    <i class="bi bi-eye btn_show_pass toggle-password" onclick="togglePassword()" tabindex="-1"></i>
                                </div>
                                @error('password')                                    
                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Checkbox -->
                            <div class="mb-3 form-check">
                                <input name="remember_me" type="checkbox" @if (old('remember_me')) checked @endif class="form-check-input" id="exampleCheck1">
                                <label class="form-check-label" for="exampleCheck1">Remember me</label>
                            </div>

                            <!-- Button -->
                            <div class="row align-items-center">
                                <div class="col-sm-4">
                                    <button type="submit" class="btn btn-success">Sign me up</button>
                                </div>
                                <div class="col-sm-8 text-sm-end">
                                    <span>Have an account? <a href="{{ route('signin') }}"><u>Sign in</u></a></span>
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

    <!-- Template Functions -->
    <script src="{{ asset('assets/js/functions.js') }}"></script>
@endsection

