@extends('Dashboard.layout')
@section('main')
  <!-- **************** MAIN CONTENT START **************** -->
  <main>
    <!-- ======================= Main contain START -->
    <section class="py-4">
      <div class="container">
        <div class="row pb-4">
          <div class="col-12">
            <!-- Title -->
            <h1 class="mb-0 h2">Create a Categorie</h1>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <!-- Chart START -->
            <div class="card border">
              <!-- Card body -->
              <div class="card-body">


                <!-- Form START -->
                <form id="post-form" method="POST" action="{{ route('category.create') }}" enctype="multipart/form-data">
				        @csrf
                  <!-- Main form -->
                  <div class="row">
                    <div class="col-12">

                      <!-- Post name -->
                      <div class="mb-3">
                        <label class="form-label">Categorie name</label>
                        <input id="con-name" name="name" value="{{ old('name') }}" type="text" class="form-control {{ request()->segment(1) == 'en'? 'text-start' : 'text-end' }}" placeholder="Categorie name" />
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
                        <ul class="nav nav-pills justify-content-start" id="pills-tab" role="tablist">
                          <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-one-tab" data-bs-toggle="pill" data-bs-target="#pills-one" type="button" role="tab">
                              English
                            </button>
                          </li>
                          <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-two-tab" data-bs-toggle="pill" data-bs-target="#pills-two" type="button" role="tab">
                              Arabic
                            </button>
                          </li>
                        </ul>

                        <div class="tab-content border p-3 rounded bg-light" id="pills-tabContent">
                          <!-- English -->
                          <div class="tab-pane fade show active" id="pills-one" role="tabpanel">
                            <label class="form-label">description </label>
                            <textarea id="content_en" class="form-control ckeditor" name="content[en]" rows="3" placeholder="Add description">{{ old('content.en') }}</textarea>
                          </div>
                          <!-- Arabic -->
                          <div class="tab-pane fade" id="pills-two" role="tabpanel">
                            <label class="form-label">الوصف</label>
                            <textarea id="content_ar" class="form-control ckeditor" name="content[en]" rows="3" placeholder="Add description">{{ old('content.en') }}</textarea>
                           </div>
                          @error('description.en')                                    
                          <div class="alert alert-danger p-0 px-1 ms_input_validate mt-3" role="alert">
                              {{ $message }}
                          </div>
                          @enderror
                          @error('description.ar')                                    
                          <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>

                      </div>
                    </div>

                    <div class="col-12 mt-4">
                      <div class="mb-3">
                        <!-- Image -->
                        <div class="row align-items-center mb-2">
                          <div class="col-sm-8 col-md-10 position-relative mb-3">
                            <h6 class="my-2">Add Categorie image </h6>
                            <label class="w-100" style="cursor:pointer;">
                              <span>
                                <input class="form-control stretched-link" type="file" name="image" id="image-input" accept="image/*">
                              </span>
                            </label>
                            @error('image')                                    
                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                {{ $message }}
                            </div>
                            @enderror
                          </div>
                          <div class="col-4 mb-3">
                            <div class="position-relative">
                              <img id="preview-img" class="rounded" src="" alt="" style="display: none;">
                              <div id="remove-btn" class="position-absolute top-0 end-0 mt-n2 me-n2" style="display: none;">
                                <button class="btn btn-icon btn-xs btn-danger" href="#" id="remove-image"><i class="bi bi-x"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <p class="small mb-0 mt-2"><b>Note:</b> Only JPG, JPEG, and PNG formats are allowed. Our suggested dimensions are 1000px × 750px (4:3 aspect ratio). Larger images will be cropped to fit our thumbnails/previews. Please make sure your image is clear and showcases the artistic details well.</p>
                      </div>
                    </div>

                    <!-- Create Categorie button -->
                    <div class="col-md-12 text-start">
                      <button class="btn btn-primary w-100" type="submit">
                        Create Categorie
                      </button>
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
    <script src="{{ asset('assets/js/add-categorie.js') }}"></script>
    {{-- <script src="{{ asset('ckeditor/ckeditor.js') }}"></script> --}}

    <script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>

    <script>
      if (CKEDITOR.instances.content_ar) CKEDITOR.instances.content_en.destroy(true);
      if (CKEDITOR.instances.content_en) CKEDITOR.instances.content_ar.destroy(true);

      CKEDITOR.replace('content_ar', {
        toolbar: [
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'SelectAll','-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote','-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl' ] },

                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ],
      });

      CKEDITOR.replace('content_en', {
        toolbar: [
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'SelectAll','-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote','-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl' ] },

                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ],
      });


        
        // if (CKEDITOR.instances.editor) {
        //     CKEDITOR.instances.editor.destroy(true);
        // }
        window.CKEDITOR = window.CKEDITOR || {};
        CKEDITOR.error = function() {};
        CKEDITOR.warn = function() {};
    </script>


@endsection

