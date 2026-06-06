@extends('Dashboard.layout')
@section('title', 'Update Category | Dashboard')
@section('description', 'Modify existing category details, update localized content, and manage associated meta information.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
        Main contain START -->
        <section class="py-4">
            <div class="container">
                <div class="row pb-4">
                    <div class="col-12">
                        <!-- Title -->
                        <h1 class="mb-0 h2">{{ __('dashboard/categories.update-category.title') }}</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Chart START -->
                        <div class="card border">
                            <!-- Card body -->
                            <div class="card-body">

                                <!-- Form START -->
                                <form id="post-form" action="{{ route('category.update', $category) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @method('PUT')
                                    @csrf
                                    <!-- Main form -->
                                    <div class="row">
                                        <div class="col-12">

                                            <!-- Post name -->
                                            <div class="mb-3">
                                                <label
                                                    class="form-label">{{ __('dashboard/categories.update-category.name_label') }}</label>
                                                <input id="con-name" name="name"
                                                    value="{{ old('name') ?? $category->name }}" @readonly($category->name == 'other')
                                                    type="text"
                                                    class="form-control {{ request()->segment(1) == 'en' ? 'text-start' : 'text-end' }}"
                                                    placeholder="{{ __('dashboard/categories.update-category.name_placeholder') }}" />
                                                @error('name')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Short description -->
                                        <div class="col-12">
                                            <div class="mb-3 mt-2">
                                                <ul class="nav nav-pills justify-content-start" id="pills-tab"
                                                    role="tablist">
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link position-relative active" id="pills-one-tab"
                                                            data-bs-toggle="pill" data-bs-target="#pills-one" type="button"
                                                            role="tab">
                                                            @error('*.en')
                                                                <span class="notif-badge animation-blink"></span>
                                                            @enderror
                                                            {{ __('dashboard/categories.update-category.english') }}
                                                        </button>
                                                    </li>
                                                    <li class="nav-item position-relative" role="presentation">
                                                        <button class="nav-link" id="pills-two-tab" data-bs-toggle="pill"
                                                            data-bs-target="#pills-two" type="button" role="tab">
                                                            {{ __('dashboard/categories.update-category.arabic') }}
                                                        </button>
                                                        @error('*.ar')
                                                            <span class="notif-badge animation-blink"></span>
                                                        @enderror
                                                    </li>
                                                </ul>

                                                <div class="tab-content border p-3 rounded bg-light" id="pills-tabContent">
                                                    <!-- English -->
                                                    <div class="tab-pane fade show active" id="pills-one" role="tabpanel">
                                                        <label
                                                            class="form-label">{{ __('dashboard/categories.update-category.description_label') }}</label>
                                                        <textarea name='description[en]' class="form-control {{ request()->segment(1) == 'en' ? 'text-start' : 'text-end' }}"
                                                            rows="3" placeholder="{{ __('dashboard/categories.update-category.description_placeholder') }}">{{ old('description.en') ?? $category->getTranslation('description', 'en') }}</textarea>
                                                        @error('description.en')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                    <!-- Arabic -->
                                                    <div class="tab-pane fade" id="pills-two" role="tabpanel">
                                                        <label
                                                            class="form-label">{{ __('dashboard/categories.update-category.description_ar_label') }}</label>
                                                        <textarea name='description[ar]' class="form-control {{ request()->segment(1) == 'en' ? 'text-end' : 'text-start' }}"
                                                            rows="3" placeholder="{{ __('dashboard/categories.update-category.description_ar_placeholder') }}">{{ old('description.ar') ?? $category->getTranslation('description', 'ar') }}</textarea>
                                                        @error('description.ar')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12 mt-4">
                                            <div class="mb-3">
                                                <!-- Image -->
                                                <div class="row align-items-center mb-2">

                                                    <div class="col-sm-8 col-md-10 position-relative mb-3">
                                                        <h6 class="my-2">
                                                            {{ __('dashboard/categories.update-category.image_label') }}
                                                        </h6>
                                                        <label class="w-100" style="cursor:pointer;">
                                                            <span>
                                                                <input class="form-control stretched-link" type="file"
                                                                    name="image" id="image-input" accept="image/*"
                                                                    style="z-index: 1;">
                                                            </span>
                                                        </label>
                                                        @error('image')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-4  mb-3">
                                                        <div class="position-relative">
                                                            <img id="preview-img" class="rounded"
                                                                src="{{ $category->name == 'other' ? asset('assets/images/default_other_image.jpg') : asset('storage/dashboard/assets/images/categories/' . $category->image) }}"
                                                                alt="{{ __('dashboard/categories.update-category.image_alt') }}">
                                                            <div class="position-absolute top-0 end-0 mt-n2 me-n2">
                                                                <button class="btn btn-icon btn-xs btn-primary"
                                                                    href="#" id="trigger-upload">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <p class="small mb-0 mt-2">
                                                    {{ __('dashboard/categories.update-category.image_note') }}</p>
                                            </div>
                                        </div>

                                        <!-- Categorie buttons -->
                                        <div class="col-md-12 text-start mt-3">
                                            <button class="btn btn-primary w-500" type="submit">
                                                {{ __('dashboard/buttons.save_changes') }}
                                            </button>
                                            <a href="{{ route('categories') }}" class="btn btn-danger w-500">
                                                {{ __('dashboard/buttons.cancel_btn') }}
                                            </a>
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
        <!-- ======================= Main contain END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
        JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/quill/js/quill.min.js') }}"></script>
    <script src="{{ asset('assets/js/edit-categorie.js') }}"></script>
@endsection
