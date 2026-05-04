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
            <!-- Title -->
            <h1 class="mb-0 h2">{{ __('dashboard/posts.create-post.create_post_title') }}</h1>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <!-- Card START -->
            <div class="card border">
              <div class="card-body">

                <!-- Form START -->
                <form id="post-form" action="{{ route('post.create') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <!-- Language Tabs -->
                  <ul class="nav nav-pills mb-3 justify-content-start" id="pills-tab" role="tablist">
                    <li class="nav-item position-relative" role="presentation">
                      @error('*.en')
                        <span class="notif-badge animation-blink"></span>
                      @enderror
                      <button class="nav-link active" id="pills-one-tab" data-bs-toggle="pill" data-bs-target="#pills-one" type="button" role="tab">
                        {{ __('dashboard/posts.create-post.english') }}
                      </button>
                    </li>
                    <li class="nav-item position-relative" role="presentation">
                      @error('*.ar')
                        <span class="notif-badge animation-blink"></span>
                      @enderror
                      <button class="nav-link" id="pills-two-tab" data-bs-toggle="pill" data-bs-target="#pills-two" type="button" role="tab">
                        {{ __('dashboard/posts.create-post.arabic') }}
                      </button>
                    </li>
                  </ul>

                  <!-- Main form start -->
                  <div class="row">
                    <div class="tab-content border p-3 rounded bg-light" id="pills-tabContent">

                      <!-- English -->
                      <div class="tab-pane fade show active" id="pills-one" role="tabpanel">
                        <!-- Post name -->
                        <div class="col-12">
                          <div class="mb-3">
                            <label class="form-label">{{ __('dashboard/posts.create-post.post_name') }}</label>
                            <input id="con-name" name="title[en]" value="{{ old('title.en') }}" type="text" class="form-control" placeholder="{{ __('dashboard/posts.create-post.post_name') }}" />
                            @error('title.en')                                  
                              <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>

                        <!-- Short description -->
                        <div class="col-12">
                          <div class="mb-3">
                            <label class="form-label">{{ __('dashboard/posts.create-post.short_description') }}</label>
                            <textarea class="form-control" name="description[en]" rows="3" placeholder="{{ __('dashboard/posts.create-post.add_description') }}">{{ old('description.en') }}</textarea>
                            @error('description.en')                                  
                              <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>

                        <!-- Post body -->
                        <div class="col-md-12">
                          <div class="mb-3">
                            <label class="form-label">{{ __('dashboard/posts.create-post.post_body') }}</label>
                            <div class="bg-light border border-bottom-0 rounded-top p-0 m-0" id="quilltoolbar"></div>
                            <div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"  id="quilleditor-en">{!! old('body.en') !!}</div>
                            <input type="hidden" name="body[en]" id="hidden-input-en" />
                            @error('body.en')                                  
                              <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                      </div>
                      <!-- Arabic -->
                      <div class="tab-pane fade" id="pills-two" role="tabpanel">
                        <!-- Post name -->
                        <div class="col-12">
                          <div class="mb-3">
                            <label class="form-label">{{ __('dashboard/posts.create-post.post_name_ar') }}</label>
                            <input id="con-name" value="{{ old('title.ar') }}" name="title[ar]" type="text" class="form-control text-end" placeholder="{{ __('dashboard/posts.create-post.post_name_ar') }}" />
                            @error('title.ar')                                  
                              <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>

                        <!-- Short description -->
                        <div class="col-12">
                          <div class="mb-3">
                            <label class="form-label">{{ __('dashboard/posts.create-post.short_description_ar') }}</label>
                            <textarea class="form-control text-end" name="description[ar]" rows="3" placeholder="{{ __('dashboard/posts.create-post.add_description_ar') }}">{{ old('description.ar') }}</textarea>
                            @error('description.ar')                                  
                              <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>

                        <!-- Post body -->
                        <div class="col-md-12">
                          <div class="mb-3">
                            <label class="form-label">{{ __('dashboard/posts.create-post.post_body') }}</label>
                            <div class="bg-light border border-bottom-0 rounded-top p-0 m-0" id="quilltoolbar"></div>
                            <div class="bg-body border rounded-bottom h-300 overflow-hidden quilleditor"  id="quilleditor-ar">{!! old('body.ar') !!}</div>
                            <input type="hidden" name="body[ar]" id="hidden-input-ar" />
                            @error('body.ar')                                  
                              <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Image -->
                    <div class="col-12 mt-2 mb-3">
                      <div class="mb-3">
                        <div class="row align-items-center mb-2">
                          <div class="col-sm-8 col-md-10 position-relative mb-3">
                            <h6 class="my-2">{{ __('dashboard/posts.create-post.add_blog_image') }}</h6>
                            <label class="w-100" style="cursor:pointer;">
                              <span>
                                <input class="form-control stretched-link" type="file" name="image" id="image-input">
                              </span>
                            </label>
                            @error('image')                                  
                              <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                            @enderror
                          </div>
                          <div class="col-4 mb-3">
                            <div class="position-relative">
                              <img id="preview-img" class="rounded" alt="" style="display: none;">
                              <div id="remove-btn" class="position-absolute top-0 end-0 mt-n2 me-n2" style="display: none;">
                                <button class="btn btn-icon btn-xs btn-danger" href="#" id="remove-image"><i class="bi bi-x"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <p class="small mb-0 mt-2">{{ __('dashboard/posts.create-post.note_image') }}</p>
                      </div>
                    </div>

                    <!-- Tags -->
                    <div class="col-lg-7">
                      <div class="mb-3">
                        <label class="form-label">{{ __('dashboard/posts.create-post.tags') }}</label>
                        <div id="tag-box" class="tag-box">
                          @if (old('tags'))
                              @foreach (old('tags') as $tag)
                                  <span class="tag"><span class="remove-tag" title="{{ __('dashboard/posts.create-post.delete') }}">×</span>{{ $tag }}</span>
                              @endforeach
                          @endif
                          <input type="text" id="tag-input-field" class="form-control border-0 p-0 m-0 shadow-none" placeholder="{{ __('dashboard/posts.create-post.type_and_enter') }}" />
                          <input type="hidden" name="tags[]" value="">
                        </div>
                        @error('tags')                                  
                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                        @enderror
                        <small>{{ __('dashboard/posts.create-post.tags_note') }}</small>
                      </div>
                    </div>

                    <!-- Category -->
                    <div class="col-lg-5">
                      <div class="mb-3">
                        <label class="form-label">{{ __('dashboard/posts.create-post.category') }}</label>
                        <select class="form-select" name="category" aria-label="Default select example">
                          @foreach ($categories as $category)
                          <option value="{{ $category->id }}" @selected($category->name == 'other')>{{ $category->name }}</option>
                          @endforeach
                        </select>
                        @error('category')                                  
                          <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Checkboxes -->
                    <div class="mb-4 position-relative">
                      <input name="status" type="checkbox" checked class="form-check-input" id="exampleCheck1">
                      <label class="form-check-label" for="exampleCheck1">{{ __('dashboard/posts.create-post.publish_directly') }}</label>
                    </div>
                    <div class="mb-3 position-relative">
                      <input name="show_in_header" type="checkbox" class="form-check-input" id="exampleCheck2">
                      <label class="form-check-label" for="exampleCheck2">{{ __('dashboard/posts.create-post.view_in_header') }}</label>
                    </div>

                    <!-- Submit button -->
                    <div class="col-md-12 text-start">
                      <button class="btn btn-primary w-100" type="submit">
                        {{ __('dashboard/buttons.create_post') }}
                      </button>
                    </div>
                  </div>
                  <!-- Main form end -->
                </form>
                <!-- Form END -->

              </div>
            </div>
            <!-- Card END -->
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
    <script src="{{ asset('assets/js/post-create.js') }}"></script>
@endsection

