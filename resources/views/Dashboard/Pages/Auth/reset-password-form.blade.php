@extends('Dashboard.layout')
@section('title', 'Reset Password | Dashboard')
@section('description', 'Create a new, secure password for your account to restore access and ensure your data remains protected.')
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
                            <h2>{{ __('auth.reset-password-form.title') }}</h2>
                            <!-- Form START -->
                            <form class="mt-4" method="POST" action="{{ route('reset.password.process') }}">
                                @csrf

                                <!-- Password -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label"
                                        for="signupPassword">{{ __('auth.reset-password-form.password_label') }}</label>
                                    <div class="input-group show_pass_container">
                                        <input name="password" type="password" class="form-control" id="signupPassword"
                                            placeholder="{{ __('auth.reset-password-form.password_placeholder') }}">
                                        <i class="bi bi-eye btn_show_pass toggle-password" onclick="togglePassword()"
                                            tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label"
                                        for="signupConfirmPassword">{{ __('auth.reset-password-form.confirm_password_label') }}</label>

                                    <div class="input-group show_pass_container">
                                        <input name="password_confirmation" type="password" class="form-control"
                                            id="signupConfirmPassword"
                                            placeholder="{{ __('auth.reset-password-form.password_placeholder') }}">
                                        <i class="bi bi-eye btn_show_pass toggle-password" onclick="togglePassword()"
                                            tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-12 mt-3">
                                        <button type="submit" class="btn btn-success col-12">
                                            {{ __('dashboard/buttons.submit_btn') }}
                                        </button>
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
