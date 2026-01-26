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

                        <h2>{{ __('auth.signup.title') }}</h2>

                        <!-- Form START -->
                        <form class="mt-4" method="POST" action="{{ route('signup.record') }}">
                            @csrf

                            <!-- First & Last Name side by side -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="firstName">
                                        {{ __('auth.signup.first_name_label') }}
                                    </label>
                                    <input
                                        name="f_name"
                                        value="{{ old('f_name') }}"
                                        type="text"
                                        class="form-control"
                                        id="firstName"
                                        placeholder="{{ __('auth.signup.first_name_placeholder') }}"
                                    >
                                    @error('f_name')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="lastName">
                                        {{ __('auth.signup.last_name_label') }}
                                    </label>
                                    <input
                                        name="l_name"
                                        value="{{ old('l_name') }}"
                                        type="text"
                                        class="form-control"
                                        id="lastName"
                                        placeholder="{{ __('auth.signup.last_name_placeholder') }}"
                                    >
                                    @error('l_name')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label" for="exampleInputEmail1">
                                    {{ __('auth.signup.email_label') }}
                                </label>
                                <input
                                    name="email"
                                    value="{{ old('email') }}"
                                    type="text"
                                    class="form-control"
                                    id="exampleInputEmail1"
                                    placeholder="{{ __('auth.signup.email_placeholder') }}"
                                >
                                @error('email')
                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small id="emailHelp" class="form-text">
                                    {{ __('auth.signup.email_help') }}
                                </small>
                            </div>

                            <!-- Password -->
                            <div class="mb-3 position-relative d-flex w-100 gap-2">
                                <div class="w-100">
                                    <label class="form-label" for="password">
                                        {{ __('auth.signup.password_label') }}
                                    </label>
                                    <div class="input-group show_pass_container">
                                        <input
                                            type="password"
                                            name="password"
                                            class="form-control"
                                            id="password"
                                            placeholder="{{ __('auth.signup.password_placeholder') }}"
                                        >
                                        <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="w-100">
                                    <label class="form-label" for="confirmPassword">
                                        {{ __('auth.signup.confirm_password_label') }}
                                    </label>
                                    <div class="input-group show_pass_container">
                                        <input
                                            type="password"
                                            name="password_confirmation"
                                            class="form-control"
                                            id="confirmPassword"
                                            placeholder="{{ __('auth.signup.password_placeholder') }}"
                                        >
                                        <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Checkbox -->
                            <div class="mb-3 form-check">
                                <input
                                    name="remember_me"
                                    type="checkbox"
                                    @if (old('remember_me')) checked @endif
                                    class="form-check-input"
                                    id="exampleCheck1"
                                >
                                <label class="form-check-label" for="exampleCheck1">
                                    {{ __('auth.signup.remember_me') }}
                                </label>
                            </div>

                            <!-- Button -->
                            <div class="row align-items-center">
                                <div class="col-sm-4">
                                    <button type="submit" class="btn btn-success">
                                        {{ __('dashboard/buttons.signup_btn') }}
                                    </button>
                                </div>

                                <div class="col-sm-8 text-sm-end">
                                    {!! __('auth.signup.have_account', [
                                        'url' => route('signin')
                                    ]) !!}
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

