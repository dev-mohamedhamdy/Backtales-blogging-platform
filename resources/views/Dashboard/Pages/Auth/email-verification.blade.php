@extends('Dashboard.layout')
@section('title', 'Verify Your Account | Dashboard')
@section('description', 'Enter the verification code sent to your email or phone to confirm your identity and secure your account.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- ======================= Inner intro START -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-10 col-lg-8 col-xl-6 mx-auto">
                        <div class="p-4 p-sm-5 bg-primary text-center bg-opacity-10 rounded">

                            <h2>{{ __('auth.email-verification.title') }}</h2>

                            <!-- Form START -->
                            <form class="mt-4 text-center" method="POST"
                                action="{{ route('admin.check.verification.notice') }}">
                                @csrf

                                <!-- OTP -->
                                <div class="mb-4 mx-4">
                                    <label class="form-label mb-4 text-balance" for="otpInput">
                                        {!! __('auth.email-verification.description', ['email' => $adminSession->email]) !!}
                                    </label>

                                    <div class="otp-input-group" id="otpInput">
                                        <input type="text" name="code[0]" maxlength="1" inputmode="numeric">
                                        <input type="text" name="code[1]" maxlength="1" inputmode="numeric">
                                        <input type="text" name="code[2]" maxlength="1" inputmode="numeric">
                                        <input type="text" name="code[3]" maxlength="1" inputmode="numeric">
                                        <input type="text" name="code[4]" maxlength="1" inputmode="numeric">
                                        <input type="text" name="code[5]" maxlength="1" inputmode="numeric">
                                    </div>

                                    @error('code.*')
                                        <div class="alert text-danger text-nowrap p-0 mt-2 ms_input_validate" role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    @if ($errors->has('message'))
                                        <div class="alert text-danger text-nowrap p-0 mt-2 ms_input_validate"
                                            role="alert">
                                            {{ $errors->first('message') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Button -->
                                <div class="d-flex align-items-center mb-2">
                                    <div class="mx-auto col-9 row">
                                        <button type="submit" class="btn btn-success-soft">
                                            {{ __('dashboard/buttons.submit_btn') }}
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12 text-center">
                                    <span id="resendWrapper" style="text-wrap: nowrap;">
                                        {{ __('auth.email-verification.not_received') }}
                                        <button type="button" id="resendBtn" class="btn btn-link mt-1 p-0" disabled
                                            style="pointer-events: none;">
                                            <u>{{ __('dashboard/buttons.resend') }}</u>
                                        </button>
                                    </span>
                                </div>
                            </form>
                            <!-- Form END -->

                            <hr>

                            <div class="text-center">
                                <p>{{ __('auth.email-verification.expire_note') }}</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Inner intro END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
        JS libraries, plugins and custom scripts -->
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        window.appConfig = {
            resendVerificationUrl: "{{ route('admin.resend.verification.notice') }}",
            csrfToken: "{{ csrf_token() }}"
        };
    </script>
    <script src="{{ asset('assets/js/otp-code.js') }}"></script>
@endsection
