@extends('Dashboard.layout')
@section('title', 'Sign In | Dashboard')
@section('description', 'Access your administrative account by entering your credentials to manage and monitor system activities.')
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

                            <h2>{{ __('auth.signin.title') }}</h2>

                            <!-- Form START -->
                            <form class="mt-4" method="POST" action="{{ route('signin.check') }}">
                                @csrf
                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" for="exampleInputEmail1">
                                        {{ __('auth.signin.email_label') }}
                                    </label>
                                    <input name="email" value="{{ old('email') }}" class="form-control"
                                        id="exampleInputEmail1" placeholder="{{ __('auth.signin.email_placeholder') }}">

                                    @error('email')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password + Toggle -->
                                <div class="mb-3 position-relative">
                                    <div class="w-100">
                                        <label class="form-label" for="password">
                                            {{ __('auth.signin.password_label') }}
                                        </label>

                                        <div class="input-group show_pass_container">
                                            <input type="password" name="password" class="form-control" id="password"
                                                placeholder="{{ __('auth.signin.password_placeholder') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>

                                        @error('password')
                                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        @error('dashboard-limit')
                                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Checkbox -->
                                <div class="mb-3 form-check d-flex justify-content-between">
                                    <div>
                                        <input name="remember_me" @if (old('remember_me')) checked @endif
                                            type="checkbox" class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">
                                            {{ __('auth.signin.remember_me') }}
                                        </label>
                                    </div>

                                    <div>
                                        <a href="{{ route('reset.password.email') }}">
                                            {{ __('dashboard/buttons.forgot_password') }}
                                        </a>
                                    </div>
                                </div>

                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-success">
                                            {{ __('dashboard/buttons.submit_btn') }}
                                        </button>
                                    </div>

                                    <div class="col-sm-8 text-sm-end">
                                        {!! __('auth.signin.no_account', [
                                            'url' => route('signup'),
                                        ]) !!}
                                    </div>
                                </div>
                            </form>
                            <!-- Form END -->

                            <hr>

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
