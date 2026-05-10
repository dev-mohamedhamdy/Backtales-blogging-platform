@extends('Dashboard.layout')
@section('title', 'General Website Settings | Dashboard')
@section('description', 'Configure global site configurations, including site name, logos, social media links, and primary localization defaults.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Post edit START -->
        <section class="py-4">
            <div class="container">
                <div class="row pb-4">
                    <div class="col-12">
                        <!-- Title -->
                        <h1 class="mb-0 h2">{{ __('dashboard/settings.web-setting.site_information') }}</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Chart START -->
                        <div class="card border h-100">
                            <!-- Card body -->
                            <div class="card-body">
                                <form id="post-form" action="{{ route('setting.web.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <!-- Main form -->
                                    <div class="row">
                                        <!-- Image -->
                                        <div class="col-12 mt-4 mb-2">
                                            <div class="mb-3">
                                                <div class="row align-items-center mb-2">

                                                    <div class="col-sm-8 col-md-10 position-relative mb-3">
                                                        <h6 class="my-2">
                                                            {{ __('dashboard/settings.web-setting.website_logo') }}</h6>
                                                        <label class="w-100" style="cursor:pointer;">
                                                            <span>
                                                                <input class="form-control stretched-link" type="file"
                                                                    name="logo" id="image-input" accept="image/*"
                                                                    style="z-index: 1;">
                                                            </span>
                                                        </label>
                                                        @error('logo')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-4  mb-3">
                                                        <div class="position-relative">
                                                            <img id="preview-img" class="rounded"
                                                                src="{{ $webSetting->logo ? asset('storage/Dashboard/assets/images/web-setting/' . $webSetting->logo) : asset('assets/images/logo.svg') }}"
                                                                alt="{{ __('dashboard/settings.web-setting.article_image') }}">
                                                            <div class="position-absolute top-0 end-0 mt-n2 me-n2">
                                                                <button class="btn btn-icon btn-xs btn-primary"
                                                                    type="button" id="trigger-upload">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <p class="small mb-0 mt-2">
                                                    <b>{{ __('dashboard/settings.web-setting.note') }}:</b>
                                                    {{ __('dashboard/settings.web-setting.logo_note') }}
                                                </p>
                                            </div>
                                            <div class="mb-3">
                                                <div class="row align-items-center mb-2">

                                                    <div class="col-sm-8 col-md-10 position-relative mb-3">
                                                        <h6 class="my-2">
                                                            {{ __('dashboard/settings.web-setting.website_logo_light') }}
                                                        </h6>
                                                        <label class="w-100" style="cursor:pointer;">
                                                            <span>
                                                                <input class="form-control stretched-link" type="file"
                                                                    name="logo_light" id="image-input-light"
                                                                    accept="image/*" style="z-index: 1;">
                                                            </span>
                                                        </label>
                                                        @error('logo_light')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-4  mb-3">
                                                        <div class="position-relative bg-dark">
                                                            <img id="preview-img-light" class="rounded"
                                                                src="{{ $webSetting->logo_light ? asset('storage/Dashboard/assets/images/web-setting/' . $webSetting->logo_light) : asset('assets/images/logo-light.svg') }}"
                                                                alt="{{ __('dashboard/settings.web-setting.article_image') }}">
                                                            <div class="position-absolute top-0 end-0 mt-n2 me-n2">
                                                                <button type="button"
                                                                    class="btn btn-icon btn-xs btn-primary"
                                                                    id="trigger-upload-light">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <p class="small mb-0 mt-2">
                                                    <b>{{ __('dashboard/settings.web-setting.note') }}:</b>
                                                    {{ __('dashboard/settings.web-setting.logo_light_note') }}
                                                </p>
                                            </div>
                                            <div class="mb-3">
                                                <div class="row align-items-center mb-2">

                                                    <div class="col-sm-8 col-md-10 position-relative mb-3">
                                                        <h6 class="my-2">
                                                            {{ __('dashboard/settings.web-setting.website_favicon') }}</h6>
                                                        <label class="w-100" style="cursor:pointer;">
                                                            <span>
                                                                <input class="form-control stretched-link" type="file"
                                                                    name="favicon" id="input-favicon" style="z-index: 1;">
                                                            </span>
                                                        </label>
                                                        @error('favicon')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-4  mb-3">
                                                        <div class="position-relative">
                                                            <img id="image-favicon" class="rounded"
                                                                src="{{ $webSetting->favicon ? asset('storage/Dashboard/assets/images/web-setting/' . $webSetting->favicon) : asset('assets/images/favicon.ico') }}"
                                                                alt="{{ __('dashboard/settings.web-setting.article_image') }}">
                                                            <div class="position-absolute top-0 end-0 mt-n2 me-n2">
                                                                <button type="button"
                                                                    class="btn btn-icon btn-xs btn-primary"
                                                                    id="trigger-favicon">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <p class="small mb-0 mt-2">
                                                    <b>{{ __('dashboard/settings.web-setting.note') }}:</b>
                                                    {{ __('dashboard/settings.web-setting.website_favicon_note') }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Meta Description -->
                                        <div class="col-12 mb-4">
                                            <div class="mb-0">
                                                <label
                                                    class="form-label">{{ __('dashboard/settings.web-setting.meta_description') }}</label>
                                                <textarea class="form-control" name="meta_description" rows="3"
                                                    placeholder="{{ __('dashboard/settings.web-setting.add_description') }}">{{ old('meta_description') ?? $webSetting->meta_description }}</textarea>
                                            </div>
                                            @error('meta_description')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <!-- Footer Description -->
                                        <div class="mb-4 ">
                                            <!-- Section Label -->
                                            <label class="form-label fw-semibold">
                                                {{ __('dashboard/settings.web-setting.footer_description') }}
                                            </label>
                                            <div class="footer-description-wrapper">
                                                <!-- Language Tabs -->
                                                <ul class="nav nav-pills mb-3" id="footer-description-tabs" role="tablist">
                                                    <!-- English Tab -->
                                                    <li class="nav-item position-relative" role="presentation">
                                                        @error('footer_description.en')
                                                            <span class="notif-badge animation-blink"></span>
                                                        @enderror
                                                        <button
                                                            class="nav-link active"
                                                            id="footer-description-en-tab"
                                                            data-bs-toggle="pill"
                                                            data-bs-target="#footer-description-en-pane"
                                                            type="button"
                                                            role="tab"
                                                            aria-controls="footer-description-en-pane"
                                                            aria-selected="true">
                                                            {{ __('dashboard/settings.web-setting.lang_en') }}
                                                        </button>
                                                    </li>

                                                    <!-- Arabic Tab -->
                                                    <li class="nav-item position-relative" role="presentation">
                                                        @error('footer_description.ar')
                                                            <span class="notif-badge animation-blink"></span>
                                                        @enderror
                                                        <button
                                                            class="nav-link"
                                                            id="footer-description-ar-tab"
                                                            data-bs-toggle="pill"
                                                            data-bs-target="#footer-description-ar-pane"
                                                            type="button"
                                                            role="tab"
                                                            aria-controls="footer-description-ar-pane"
                                                            aria-selected="false">
                                                            {{ __('dashboard/settings.web-setting.lang_ar') }}
                                                        </button>
                                                    </li>
                                                </ul>

                                                <!-- Tab Content -->
                                                <div class="tab-content border rounded p-3 bg-light" id="footer-description-tab-content">

                                                    <!-- English Content -->
                                                    <div
                                                        class="tab-pane fade show active"
                                                        id="footer-description-en-pane"
                                                        role="tabpanel"
                                                        aria-labelledby="footer-description-en-tab">
                                                        <!-- Textarea -->
                                                        <textarea
                                                            name="footer_description[en]"
                                                            id="footer_description_en"
                                                            rows="5"
                                                            class="form-control w-100 {{ request()->segment(1) == 'en' ? 'text-start' : 'text-end' }}"
                                                            placeholder="{{ __('dashboard/settings.web-setting.desc_en_label') }}">{{ old('footer_description.en', $webSetting->getTranslation('footer_description', 'en')) }}</textarea>
                                                        @error('footer_description.en')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>

                                                    <!-- Arabic Content -->
                                                    <div
                                                        class="tab-pane fade"
                                                        id="footer-description-ar-pane"
                                                        role="tabpanel"
                                                        aria-labelledby="footer-description-ar-tab">
                                                        <!-- Textarea -->
                                                        <textarea
                                                            name="footer_description[ar]"
                                                            id="footer_description_ar"
                                                            rows="5"
                                                            class="form-control w-100 {{ request()->segment(1) == 'en' ? 'text-end' : 'text-start' }}"
                                                            placeholder="{{ __('dashboard/settings.web-setting.desc_ar_label') }}">{{ old('footer_description.ar', $webSetting->getTranslation('footer_description', 'ar')) }}</textarea>
                                                        @error('footer_description.ar')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Facebook -->
                                        <div class="mb-3">
                                            <label class="form-label"
                                                for="facebook">{{ __('dashboard/settings.web-setting.facebook') }}</label>
                                            <div class="input-group mb-0">
                                                <div class="input-group-text">
                                                    <input class="form-check-input mt-0" name="is_facebook"
                                                        type="checkbox" @checked(old('is_facebook') ?? $webSetting->is_facebook)
                                                        aria-label="Checkbox for following text input">
                                                </div>
                                                <input type="text" name="facebook_url" id="facebook"
                                                    value="{{ old('facebook_url') ?? $webSetting->facebook_url }}"
                                                    class="form-control" aria-label="Text input with checkbox">
                                            </div>
                                            @error('facebook_url')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <!-- Twitter -->
                                        <div class="mt-0">
                                            <label class="form-label"
                                                for="twitter">{{ __('dashboard/settings.web-setting.twitter') }}</label>
                                            <div class="input-group mb-0">
                                                <div class="input-group-text">
                                                    <input class="form-check-input mt-0" name="is_twitter"
                                                        type="checkbox" @checked(old('is_twitter') ?? $webSetting->is_twitter)
                                                        aria-label="Checkbox for following text input">
                                                </div>
                                                <input type="text" id="twitter" name="twitter_url"
                                                    value="{{ old('twitter_url') ?? $webSetting->twitter_url }}"
                                                    class="form-control" aria-label="Text input with checkbox">
                                            </div>
                                            @error('twitter_url')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <!-- Linkedin -->
                                        <div class="mt-3">
                                            <label class="form-label"
                                                for="linkedin">{{ __('dashboard/settings.web-setting.linkedin') }}</label>
                                            <div class="input-group mb-0">
                                                <div class="input-group-text">
                                                    <input class="form-check-input mt-0" name="is_linkedin"
                                                        type="checkbox" @checked(old('is_linkedin') ?? $webSetting->is_linkedin)
                                                        aria-label="Checkbox for following text input">
                                                </div>
                                                <input type="text" id="linkedin" name="linkedin_url"
                                                    value="{{ old('linkedin_url') ?? $webSetting->linkedin_url }}"
                                                    class="form-control" aria-label="Text input with checkbox">
                                            </div>
                                            @error('linkedin_url')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <!-- Youtube -->
                                        <div class="mt-3">
                                            <label class="form-label"
                                                for="youtube">{{ __('dashboard/settings.web-setting.youtube') }}</label>
                                            <div class="input-group mb-0">
                                                <div class="input-group-text">
                                                    <input class="form-check-input mt-0" name="is_youtube"
                                                        type="checkbox" @checked(old('is_youtube') ?? $webSetting->is_youtube)
                                                        aria-label="Checkbox for following text input">
                                                </div>
                                                <input type="text" id="youtube" name="youtube_url"
                                                    value="{{ old('youtube_url') ?? $webSetting->youtube_url }}"
                                                    class="form-control" aria-label="Text input with checkbox">
                                            </div>
                                            @error('youtube_url')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Footer Copyright -->
                                        <div class="col-12 mt-3">
                                            <div class="mb-3">
                                                <label
                                                    class="form-label">{{ __('dashboard/settings.web-setting.footer_copyright') }}</label>
                                                <textarea class="form-control" rows="1" name="copyright"
                                                    placeholder="{{ __('dashboard/settings.web-setting.add_description') }}">{{ old('copyright') ?? $webSetting->copyright_text }}</textarea>
                                                @error('copyright')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- buttons -->
                                        <div class="col-md-12 text-start mt-3">
                                            <button class="btn btn-primary"
                                                type="submit">{{ __('dashboard/buttons.save_changes') }}</button>
                                            <a class="btn btn-danger"
                                                @if (auth()->guard('admin')->user()?->can('owner.access')) href="{{ route('dashboard') }}" @endif
                                                @if (auth()->guard('admin')->user()?->can('admin.access')) href="{{ route('admin.list') }}" @endif
                                                @if (!auth()->guard('admin')->user()?->can('admin.access')) href="{{ route('post.list') }}" @endif>{{ __('dashboard/buttons.cancel_btn') }}</a>
                                        </div>
                                    </div>
                                </form>
                                <!-- Form END -->
                            </div>
                        </div>
                        <!-- Chart END -->
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Post edit END -->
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
@endsection
<script src="{{ asset('assets/js/web-info.js') }}"></script>
@endsection
