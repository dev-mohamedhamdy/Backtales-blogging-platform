@extends('Dashboard.layout')
@section('title', 'Create New Category | Dashboard')
@section('description', 'Add a new category to the system with support for localized titles, descriptions, and automated slug generation.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Main contain START -->
        <section class="py-4">
            <div class="container">
                <div class="row pb-4">
                    <div class="col-12">
                        <!-- Title -->
                        <h1 class="mb-0 h2">{{ __('dashboard/categories.create-category.title') }}</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Chart START -->
                        <div class="card border">
                            <!-- Card body -->
                            <div class="card-body">

                                <!-- Form START -->
                                <form id="post-form" method="POST" action="{{ route('category.create') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-12">
                                            <!-- Category name -->
                                            <div class="mb-3">
                                                <label
                                                    class="form-label">{{ __('dashboard/categories.create-category.name_label') }}</label>
                                                <input id="con-name" name="name" value="{{ old('name') }}"
                                                    type="text"
                                                    class="form-control {{ request()->segment(1) == 'en' ? 'text-start' : 'text-end' }}"
                                                    placeholder="{{ __('dashboard/categories.create-category.name_placeholder') }}" />
                                                @error('name')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Description -->
                                        <div class="col-12">
                                            <div class="mb-3 mt-2">
                                                <ul class="nav nav-pills mb-3 justify-content-start" id="pills-tab"
                                                    role="tablist">
                                                    <li class="nav-item position-relative" role="presentation">
                                                        @error('*.en')
                                                            <span class="notif-badge animation-blink"></span>
                                                        @enderror
                                                        <button class="nav-link active" id="pills-one-tab"
                                                            data-bs-toggle="pill" data-bs-target="#pills-one" type="button"
                                                            role="tab">
                                                            {{ __('dashboard/categories.create-category.lang_en') }}
                                                        </button>
                                                    </li>

                                                    <li class="nav-item position-relative" role="presentation">
                                                        @error('*.ar')
                                                            <span class="notif-badge animation-blink"></span>
                                                        @enderror
                                                        <button class="nav-link" id="pills-two-tab" data-bs-toggle="pill"
                                                            data-bs-target="#pills-two" type="button" role="tab">
                                                            {{ __('dashboard/categories.create-category.lang_ar') }}
                                                        </button>
                                                    </li>
                                                </ul>

                                                <div class="tab-content border p-3 rounded bg-light" id="pills-tabContent">
                                                    <!-- English -->
                                                    <div class="tab-pane fade show active" id="pills-one" role="tabpanel">
                                                        <label
                                                            class="form-label">{{ __('dashboard/categories.create-category.desc_en_label') }}</label>
                                                        <textarea class="form-control {{ request()->segment(1) == 'en' ? 'text-start' : 'text-end' }}" name="description[en]"
                                                            rows="3" placeholder="{{ __('dashboard/categories.create-category.desc_en_placeholder') }}">{{ old('description.en') }}</textarea>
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
                                                            class="form-label">{{ __('dashboard/categories.create-category.desc_ar_label') }}</label>
                                                        <textarea class="form-control {{ request()->segment(1) == 'en' ? 'text-end' : 'text-start' }}" name="description[ar]"
                                                            rows="3" placeholder="{{ __('dashboard/categories.create-category.desc_ar_placeholder') }}">{{ old('description.ar') }}</textarea>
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

                                        <!-- Image -->
                                        <div class="col-12 mt-4">
                                            <div class="mb-3">
                                                <div class="row align-items-center mb-2">
                                                    <div class="col-sm-8 col-md-10 position-relative mb-3">
                                                        <h6 class="my-2">
                                                            {{ __('dashboard/categories.create-category.image_title') }}
                                                        </h6>
                                                        <label class="w-100" style="cursor:pointer;">
                                                            <span>
                                                                <input class="form-control stretched-link" type="file"
                                                                    name="image" id="image-input" accept="image/*">
                                                            </span>
                                                        </label>
                                                        @error('image')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>

                                                    <div class="col-4 mb-3">
                                                        <div class="position-relative">
                                                            <img id="preview-img" class="rounded" src=""
                                                                alt="" style="display: none;">
                                                            <div id="remove-btn"
                                                                class="position-absolute top-0 end-0 mt-n2 me-n2"
                                                                style="display: none;">
                                                                <button class="btn btn-icon btn-xs btn-danger"
                                                                    href="#" id="remove-image">
                                                                    <i class="bi bi-x"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <p class="small mb-0 mt-2">
                                                    {!! __('dashboard/categories.create-category.image_note') !!}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <div class="col-md-12 text-start">
                                            <button class="btn btn-primary w-100" type="submit">
                                                {{ __('dashboard/buttons.create_category') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <!-- Form END -->
                            </div>
                        </div>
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
    <script src="{{ asset('assets/js/add-categorie.js') }}"></script>
@endsection
