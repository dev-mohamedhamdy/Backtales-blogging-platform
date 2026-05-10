@extends('Web.layout')
@section('title', __('web/pages.contact-us.page_title') . ' | ' . config('app.name'))
@section('description', __('web/pages.contact-us.page_description', ['app_name' => config('app.name')]))
@section('author', config('app.name'))

@section('og-title', __('web/pages.contact-us.page_title') . ' | ' . config('app.name'))
@section('og-description', __('web/pages.contact-us.og_description'))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.contact-us.page_title') . ' | ' . config('app.name'))
@section('twitter-description', __('web/pages.contact-us.og_description'))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
     Inner intro START -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-9 mx-auto text-center">
                        <h1 class="display-4">{{ __('web/pages.contact-us.header_title') }}</h1>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
     Inner intro END -->

        <!-- =======================
     Contact info START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 mx-auto">
                        @if ($contactUsData->map_path)
                            <iframe class="w-100 h-300 grayscale" src="{{ $contactUsData->map_path }}" height="500"
                                style="border:0;" aria-hidden="false" tabindex="0"></iframe>
                        @endif

                        <div class="row mt-5 ql-editor post-content">
                            {!! $contactUsData->contact_text !!}
                        </div>

                        <hr class="my-5">

                        <div class="row">
                            <div class="col-12">
                                <h2>{{ __('web/pages.contact-us.form_title') }}</h2>
                                <p>{{ __('web/pages.contact-us.form_desc') }}</p>
                                <!-- Form START -->
                                <form class="contact-form" id="contact-form">
                                    <!-- Main form -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <!-- name -->
                                            <div class="mb-3">
                                                <input id="con-name" name="name" type="text"
                                                    class="form-control contact-input" placeholder="{{ __('web/pages.contact-us.name_placeholder') }}"
                                                    @if ($auth) value="{{ $auth->f_name . ' ' . $auth->l_name }}" @endif>
                                                <div id="name_error"
                                                    class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                    role="alert">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <!-- email -->
                                            <div class="mb-3">
                                                <input id="con-email" name="email" type="text"
                                                    class="form-control contact-input" placeholder="{{ __('web/pages.contact-us.email_placeholder') }}"
                                                    value="{{ $auth?->email }}">
                                                <div id="email_error"
                                                    class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                    role="alert">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <!-- Subject -->
                                            <div class="mb-3">
                                                <input id="con-subject" name="subject" type="text"
                                                    class="form-control contact-input" placeholder="{{ __('web/pages.contact-us.subject_placeholder') }}">
                                                <div id="subject_error"
                                                    class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                    role="alert">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <!-- Message -->
                                            <div class="mb-3">
                                                <textarea id="con-message" name="message" cols="40" rows="6" class="form-control contact-input"
                                                    placeholder="{{ __('web/pages.contact-us.message_placeholder') }}"></textarea>
                                                <div id="message_error"
                                                    class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                    role="alert">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- submit button -->
                                        <div class="col-md-12 text-start">
                                            <button
                                                class="btn btn-primary w-100 d-flex justify-content-center align-items-center gap-3 submit-message"
                                                type="submit">
                                                <div class="loader d-none"></div>
                                                <span class="submit-text">{{ __('web/pages.contact-us.send_btn') }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <!-- Form END -->
                            </div>
                        </div>
                    </div> <!-- Col END -->
                </div>
            </div>
        </section>
        <!-- =======================
     Contact info END -->

    </main>
    @include('notify::components.notify')
    <meta name="contact_submit_message" content="{{ route('contact.submit.message') }}">
    <meta name="_token" content="{{ csrf_token() }}">
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>
<script src="{{ asset('assets/js/contact-us.js') }}"></script>
@endsection