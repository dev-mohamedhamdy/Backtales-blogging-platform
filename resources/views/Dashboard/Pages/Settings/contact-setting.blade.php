@extends('Dashboard.layout')
@section('title', 'Contact Page Settings | Dashboard')
@section('description', 'Manage contact information, update location details, and configure the settings for the public contact form.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Inner intro START -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-9 mx-auto text-center">
                        <h1 class="display-4">{{ __('dashboard/settings.contact-setting.contact_us_title') }}</h1>
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Inner intro END -->

        <!-- ======================= Contact info START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 mx-auto">
                        <form action="{{ route('setting.contact.store') }}" id="post-form" method="POST">
                            @csrf
                            <div class="input-group">
                                <label class="input-group-text" id="basic-addon1" for="map">
                                    {{ __('dashboard/settings.contact-setting.embed_map') }}
                                </label>
                                <input type="text" name="map_path" class="form-control"
                                    placeholder="{{ __('dashboard/settings.contact-setting.map_url_placeholder') }}"
                                    id="map" aria-label="URL" aria-describedby="basic-addon1"
                                    value="{{ old('map_path') ?? $contactSetting->map_path }}">
                            </div>

                            @error('map_path')
                                <div class="alert mb-3 alert-danger p-0 px-1 ms_input_validate" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror

                            @if ($contactSetting->map_path == null)
                                <div class="alert alert-warning mb-1" role="alert">
                                    {{ __('dashboard/settings.contact-setting.map_warning') }}
                                </div>
                            @endif

                            <iframe class="w-100 h-300 grayscale" src="{{ $contactSetting->map_path }}" height="500"
                                style="border:0;" aria-hidden="false" tabindex="0"></iframe>

                            <!-- Main form -->
                            <div class="row mt-5">
                                <div class="col-12 mb-5 mb-sm-0">
                                    <ul class="nav nav-pills mb-3 justify-content-start" id="pills-tab" role="tablist">
                                        <li class="nav-item position-relative" role="presentation">
                                            @error('*.en')
                                                <span class="notif-badge animation-blink"></span>
                                            @enderror
                                            <button class="nav-link active" id="pills-one-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-one" type="button" role="tab">
                                                {{ __('dashboard/settings.contact-setting.english') }}
                                            </button>
                                        </li>

                                        <li class="nav-item position-relative" role="presentation">
                                            @error('*.ar')
                                                <span class="notif-badge animation-blink"></span>
                                            @enderror
                                            <button class="nav-link" id="pills-two-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-two" type="button" role="tab">
                                                {{ __('dashboard/settings.contact-setting.arabic') }}
                                            </button>
                                        </li>
                                    </ul>

                                    <div class="tab-content border p-3 rounded bg-light" id="pills-tabContent">

                                        <!-- English -->
                                        <div class="tab-pane fade show active" id="pills-one" role="tabpanel">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        {{ __('dashboard/settings.contact-setting.post_body') }}
                                                    </label>

                                                    <div class="bg-light border border-bottom-0 rounded-top p-0 m-0"
                                                        id="quilltoolbar"></div>

                                                    <div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"
                                                        id="quilleditor-en">
                                                        {!! old('contact_text.en') ?? $contactSetting->getTranslation('contact_text', 'en') !!}
                                                    </div>

                                                    <input type="hidden" name="contact_text[en]" id="hidden-input-en" />

                                                    @error('contact_text.en')
                                                        <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                            role="alert">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Arabic -->
                                        <div class="tab-pane fade" id="pills-two" role="tabpanel">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        {{ __('dashboard/settings.contact-setting.post_body') }}
                                                    </label>

                                                    <div class="bg-light border border-bottom-0 rounded-top p-0 m-0"
                                                        id="quilltoolbar"></div>

                                                    <div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"
                                                        id="quilleditor-ar">
                                                        {!! old('contact_text.ar') ?? $contactSetting->getTranslation('contact_text', 'ar') !!}
                                                    </div>

                                                    <input type="hidden" name="contact_text[ar]" id="hidden-input-ar" />

                                                    @error('contact_text.ar')
                                                        <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                            role="alert">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 text-start mt-3">
                                <button class="btn btn-primary w-100" type="submit">
                                    {{ __('dashboard/buttons.update_info') }}
                                </button>
                            </div>
                        </form>

                        <hr class="my-5">

                        <div class="row">
                            <div class="col-12">
                                <h2>{{ __('dashboard/settings.contact-setting.contact_us_heading') }}</h2>
                                <p>{{ __('dashboard/settings.contact-setting.contact_us_description') }}</p>

                                <form class="contact-form" id="contact-form" name="contactform" method="POST">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <input disabled type="text" class="form-control"
                                                    placeholder="{{ __('dashboard/settings.contact-setting.name_placeholder') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <input disabled type="text" class="form-control"
                                                    placeholder="{{ __('dashboard/settings.contact-setting.email_placeholder') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <input disabled type="text" class="form-control"
                                                    placeholder="{{ __('dashboard/settings.contact-setting.subject_placeholder') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <textarea disabled class="form-control" rows="6"
                                                    placeholder="{{ __('dashboard/settings.contact-setting.message_placeholder') }}"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12 text-start">
                                            <button class="btn btn-primary w-100" disabled>
                                                {{ __('dashboard/buttons.send_message') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Contact info END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- ======================= JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->

    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
@endsection
<script src="{{ asset('assets/js/contact-us-setting.js') }}"></script>
@endsection
