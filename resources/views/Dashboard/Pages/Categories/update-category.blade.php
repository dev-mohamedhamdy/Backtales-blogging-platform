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
            <h1 class="mb-0 h2">Edit a Categorie</h1>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <!-- Chart START -->
            <div class="card border">
              <!-- Card body -->
              <div class="card-body">


                <!-- Form START -->
                <form id="post-form" action="{{ route('category.update', $category) }}" method="POST" enctype="multipart/form-data">
				@method('PUT')
				@csrf
                  <!-- Main form -->
                  <div class="row">
                    <div class="col-12">

                      <!-- Post name -->
                      <div class="mb-3">
                        <label class="form-label">Categorie name</label>
                        <input id="con-name" name="name" value="{{ old('name') ?? $category->name }}" @readonly($category->name == 'other') type="text" class="form-control {{ request()->segment(1) == 'en'? 'text-start' : 'text-end' }}" placeholder="Categorie name" />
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
                            <textarea name='description[en]'class="form-control  {{ request()->segment(1) == 'en'? 'text-start' : 'text-end' }}" rows="3" placeholder="Add description">{{ old('description.en') ?? $category->getTranslation('description', 'en') }}</textarea>
                          </div>
                          <!-- Arabic -->
                          <div class="tab-pane fade" id="pills-two" role="tabpanel">
                            <label class="form-label">الوصف</label>
                            <textarea name='description[ar]' class="form-control {{ request()->segment(1) == 'en'? 'text-end' : 'text-start' }}" rows="3" placeholder="Add description">{{ old('description.ar') ?? $category->getTranslation('description', 'ar') }}</textarea>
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
                        <h6 class="my-2">Edit Categorie image</h6>
                        <label class="w-100" style="cursor:pointer;">
                          <span>
                            <input class="form-control stretched-link" 
                                  type="file" 
                                  name="image" 
                                  id="image-input" 
                                  accept="image/*" 
                                  style="z-index: 1;">
                          </span>
                        </label>
						            @error('image')                                    
                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                      </div>
                        <div class="col-4  mb-3">
                        <div class="position-relative">
                          <img id="preview-img" class="rounded" 
                              src="{{ asset('storage/dashboard/assets/images/categories/'.$category->image) }}" 
                              alt="Post Image">
                          <div class="position-absolute top-0 end-0 mt-n2 me-n2">
                            <button class="btn btn-icon btn-xs btn-primary" href="#" id="trigger-upload">
                              <i class="bi bi-pencil-square"></i>
                            </button>
                          </div>
                        </div>
                      </div>

                    </div>
                        <p class="small mb-0 mt-2"><b>Note:</b> Only JPG, JPEG, and PNG formats are allowed. Our suggested dimensions are 1000px × 750px (4:3 aspect ratio). Larger images will be cropped to fit our thumbnails/previews. Please make sure your image is clear and showcases the artistic details well.</p>
                      </div>
                    </div>

                    <!-- Categorie buttons -->
                    <div class="col-md-12 text-start mt-3">
                      <button class="btn btn-primary w-500" type="submit">
                        Save changes
                      </button>
                      <a href="{{ route('categories') }}" class="btn btn-danger w-500">
                        Cancel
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

