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
                        <div class="p-4 p-sm-5 bg-primary bg-opacity-10 rounded">
                            <h2>Password Reset Verification</h2>
                            <!-- Form START -->
                            <form class="mt-4 text-center" method="POST" action="{{ route('reset.password.verification.check') }}">
                                @csrf
                                <!-- OTP -->
                                <div class="mb-4 mx-4">
                                    <label class="form-label mb-4 text-balance" for="otpInput" style="text-wrap: balance;">To reset your
                                        password, enter the 6-digit code we just sent to <span
                                            class="fw-bold">{{ $email }}</span>.</label>
                                    <div class="otp-input-group" id="otpInput">
                                        <input name="code[0]" maxlength="1" inputmode="numeric">
                                        <input name="code[1]" maxlength="1" inputmode="numeric">
                                        <input name="code[2]" maxlength="1" inputmode="numeric">
                                        <input name="code[3]" maxlength="1" inputmode="numeric">
                                        <input name="code[4]" maxlength="1" inputmode="numeric">
                                        <input name="code[5]" maxlength="1" inputmode="numeric">
                                    </div>
                                    @error('code.*')
                                        <div class="alert text-danger text-nowrap p-0 mt-2 ms_input_validate " role="alert">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    @if ($errors->has('message'))
                                        <div class="alert text-danger text-nowrap p-0 mt-2 ms_input_validate " role="alert">
                                            {{ $errors->first('message') }}
                                        </div>
                                    @endif
                                </div>
                                <!-- Button -->
                                <div class="d-flex align-items-center mb-2">
                                    <div class="mx-auto col-9 row">
                                        <button type="submit" class="btn btn-success-soft">Submit</button>
                                    </div>

                                </div>

                                <div class="col-12 text-center">
                                    <span id="resendWrapper" style="text-wrap: nowrap;">
                                        If you do not receive the code!
                                        <button type="button" id="resendBtn" class="btn btn-link mt-1 p-0" disabled
                                            style="pointer-events: none;">
                                            <u>Resend</u>
                                        </button>
                                    </span>
                                </div>
                            </form>
                            <!-- Form END -->
                            <hr>
                            <!-- Social-media btn -->
                            <div class="text-center">
                                <p>Please note that this code remains valid for 15 minutes</p>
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
    <!-- =======================
                JS libraries, plugins and custom scripts -->
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Template Functions -->
    <script src="{{ asset('assets/js/functions.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        window.appConfig = {
            resendVerificationUrl: "{{ route('reset.password.resend.verification') }}",
            csrfToken: "{{ csrf_token() }}"
        };
    </script>
    <script src="{{ asset('assets/js/otp-code.js') }}"></script>
@endsection
