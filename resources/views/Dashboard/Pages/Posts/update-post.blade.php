@extends('Dashboard.layout')
@section('title', '')
@section('description', '')
@section('html')
    <html lang="en" dir="ltr">
    @php
        $ignoreTranslate = true;
    @endphp
@endsection
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Main contain START -->
        <section class="py-4">
            <div class="container">
                <div class="row pb-4">
                    <div class="col-12">
                        <h1 class="mb-0 h2">{{ __('dashboard/posts.update-post.edit_post') }}</h1>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card border">
                            <div class="card-body">

                                <form id="post-form" action="{{ route('post.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @method('PUT')
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $post->id }}">

                                    <ul class="nav nav-pills mb-3 justify-content-start">
                                        <li class="nav-item position-relative">
                                            @error('*.en')
                                                <span class="notif-badge animation-blink"></span>
                                            @enderror
                                            <button class="nav-link active" type="button" data-bs-toggle="pill"
                                                data-bs-target="#pills-one">
                                                {{ __('dashboard/posts.update-post.english') }}
                                            </button>
                                        </li>

                                        <li class="nav-item position-relative">
                                            @error('*.ar')
                                                <span class="notif-badge animation-blink"></span>
                                            @enderror
                                            <button class="nav-link" type="button" data-bs-toggle="pill"
                                                data-bs-target="#pills-two">
                                                {{ __('dashboard/posts.update-post.arabic') }}
                                            </button>
                                        </li>
                                    </ul>

                                    <div class="row">
                                        <div class="tab-content border p-3 rounded bg-light">

                                            <!-- English -->
                                            <div class="tab-pane fade show active" id="pills-one">
                                                <div class="col-12 mb-3">
                                                    <label
                                                        class="form-label">{{ __('dashboard/posts.update-post.post_name') }}</label>
                                                    <input name="title[en]"
                                                        value="{{ old('title.en') ?? $post->getTranslation('title', 'en') }}"
                                                        type="text" class="form-control"
                                                        placeholder="{{ __('dashboard/posts.update-post.post_name') }}">
                                                        @error('title.en')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label
                                                        class="form-label">{{ __('dashboard/posts.update-post.short_description') }}</label>
                                                    <textarea class="form-control" name="description[en]" rows="3"
                                                        placeholder="{{ __('dashboard/posts.update-post.add_description') }}">{{ old('description.en') ?? $post->getTranslation('description', 'en') }}</textarea>
                                                        @error('description.en')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                </div>

                                                <!-- Main toolbar -->
                                                <div class="col-md-12">
                                                    <!-- Subject -->
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label">{{ __('dashboard/posts.update-post.post_body') }}</label>

                                                        <!-- Editor toolbar -->
                                                        <div class="bg-light border border-bottom-0 rounded-top p-0 m-0"
                                                            id="quilltoolbar">
                                                            <!-- js -->
                                                        </div>
                                                        <!-- Main editor -->
                                                        <div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"
                                                            id="quilleditor-en">{!! old('body.en') ?? $post->getTranslation('content', 'en') !!}</div>


                                                        <!-- Hidden input to hold content -->
                                                        <input type="hidden" name="body[en]" id="hidden-input-en" />
                                                        @error('body.en')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Arabic -->
                                            <div class="tab-pane fade" id="pills-two">
                                                <div class="col-12 mb-3">
                                                    <label
                                                        class="form-label">{{ __('dashboard/posts.update-post.post_name_ar') }}</label>
                                                    <input name="title[ar]"
                                                        value="{{ old('title.ar') ?? $post->getTranslation('title', 'ar') }}"
                                                        type="text" class="form-control text-end"
                                                        placeholder="{{ __('dashboard/posts.update-post.post_name_ar') }}">
                                                        @error('title.ar')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label
                                                        class="form-label">{{ __('dashboard/posts.update-post.short_description_ar') }}</label>
                                                    <textarea class="form-control text-end" name="description[ar]" rows="3"
                                                        placeholder="{{ __('dashboard/posts.update-post.add_description') }}">{{ old('description.ar') ?? $post->getTranslation('description', 'ar') }}</textarea>
                                                        @error('description.ar')
                                                            <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                role="alert">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                </div>

                                                <!-- Main toolbar -->
                                                <div class="col-md-12">
                                                    <!-- Subject -->
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label">{{ __('dashboard/posts.update-post.post_body') }}</label>

                                                        <!-- Editor toolbar -->
                                                        <div class="bg-light border border-bottom-0 rounded-top p-0 m-0"
                                                            id="quilltoolbar">
                                                            <!-- js -->
                                                        </div>
                                                        <!-- Main editor -->
                                                        <div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"
                                                            id="quilleditor-ar">{!! old('body.ar') ?? $post->getTranslation('content', 'ar') !!}</div>
                                                        <!-- Hidden input to hold content -->
                                                        <input type="hidden" name="body[ar]" id="hidden-input-ar" />
                                                        @error('body.ar')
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
                                                            {{ __('dashboard/posts.update-post.edit_image') }}</h6>
                                                        <label class="w-100" style="cursor:pointer;">
                                                            <span>
                                                                <input class="form-control stretched-link" type="file"
                                                                    name="image" id="image-input" accept="image/*"
                                                                    style="z-index: 1;">
                                                                    @error('image')
                                                                        <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                                            role="alert">
                                                                            {{ $message }}
                                                                        </div>
                                                                    @enderror
                                                            </span>
                                                        </label>
                                                    </div>

                                                    <div class="col-4 mb-3">
                                                        <div class="position-relative">
                                                            <img id="preview-img" class="rounded"
                                                                src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                                                                alt="{{ __('dashboard/posts.update-post.image_alt') }}">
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
                                                    <b>{{ __('dashboard/posts.update-post.note') }}:</b>
                                                    {{ __('dashboard/posts.update-post.image_note', [
                                                        'formats' => 'JPG, JPEG, PNG',
                                                        'width' => '600px',
                                                        'height' => '450px',
                                                        'ratio' => '4:3',
                                                    ]) }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Tags -->
                                        <div class="col-lg-7">
                                            <div class="mb-3">
                                                <label
                                                    class="form-label">{{ __('dashboard/posts.update-post.tags_label') }}</label>
                                                <div id="tag-box" class="tag-box">
                                                    @if (old('tags'))
                                                        @foreach (old('tags') as $tag)
                                                            <span class="tag">
                                                                <span class="remove-tag"
                                                                    title="{{ __('dashboard/posts.update-post.delete_tag') }}">×</span>{{ $tag }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        @foreach ($post->tags as $tag)
                                                            <span class="tag">
                                                                <span class="remove-tag"
                                                                    title="{{ __('dashboard/posts.update-post.delete_tag') }}">×</span>{{ $tag->name }}
                                                            </span>
                                                        @endforeach
                                                    @endif
                                                    <input type="text" id="tag-input-field"
                                                        class="form-control border-0 p-0 m-0 shadow-none"
                                                        placeholder="{{ __('dashboard/posts.update-post.tags_placeholder') }}" />
                                                    <input type="hidden" name="tags[]" value="">
                                                </div>
                                                @error('tags')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                                <small>{{ __('dashboard/posts.update-post.tags_note') }}</small>
                                            </div>
                                        </div>

                                        <div class="col-lg-5">
                                            <!-- Categorie -->
                                            <div class="mb-3">
                                                <label
                                                    class="form-label">{{ __('dashboard/posts.update-post.category_label') }}</label>
                                                <select class="form-select" name="category"
                                                    aria-label="{{ __('dashboard/posts.update-post.category_label') }}">
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}" @selected(old('category') ? old('category') == $category->id : $category->name == $post->category->name)>
                                                            {{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- admin id hidden -->
                                        <div class="mb-4 position-relative">
                                            <input name="admin_id" value="{{ $post->admin->id }}" type="hidden">
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="mb-4 position-relative">
                                            <input name="status" type="checkbox" @checked(!empty(old()) ? old('status') != null : $post->status == 'live')
                                                class="form-check-input" id="exampleCheck1">
                                            <label class="form-check-label"
                                                for="exampleCheck1">{{ __('dashboard/posts.update-post.status_label') }}</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="mb-3 position-relative">
                                            <input name="show_in_header" type="checkbox" @checked(!empty(old()) ? old('show_in_header') != null : $post->show_in_header == true)
                                                class="form-check-input" id="exampleCheck2">
                                            <label class="form-check-label"
                                                for="exampleCheck2">{{ __('dashboard/posts.update-post.show_in_header_label') }}</label>
                                        </div>
                                        <!-- buttons -->
                                        <div class="col-md-12 text-start mt-3">
                                            <button class="btn btn-primary"
                                                type="submit">{{ __('dashboard/buttons.save_changes') }}</button>
                                            <a href="{{ route('post.list') }}" class="btn btn-danger"
                                                type="button">{{ __('dashboard/buttons.cancel_btn') }}</a>
                                        </div>
                                    </div>
                                    <!-- Main form end -->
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
    <!-- ======================= JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
    <script src="{{ asset('assets/js/post-edit.js') }}"></script>
@endsection
