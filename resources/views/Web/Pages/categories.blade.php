@extends('Web.layout')
@section('title', __('web/pages.categories.page_title') . ' | ' . config('app.name'))
@section('description', __('web/pages.categories.page_description', ['app_name' => config('app.name')]))
@section('author', config('app.name'))

@section('og-title', __('web/pages.categories.og_title') . ' | ' . config('app.name'))
@section('og-description', __('web/pages.categories.og_description', ['app_name' => config('app.name')]))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.categories.og_title') . ' | ' . config('app.name'))
@section('twitter-description', __('web/pages.categories.og_description', ['app_name' => config('app.name')]))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
     Main content START -->
        <section class="position-relative">
            <div class="container" data-sticky-container>
                <div class="row">
                    <div class="body col-lg-9 position-relative">
                        @if ($currentCategory)
                            <div class="category-content">
                                @include('Web.components.Pages.category-body')
                            </div>
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center text-center py-5 position-relative"
                                style="min-height: 50vh;">
                                <div class="mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 5rem; height: 5rem;">
                                        <i class="bi bi-search text-primary fs-2"></i>
                                    </div>
                                </div>
                                <h4 class="fw-bold text-dark">{{ __('web/pages.categories.no_results_found') }}</h4>
                                <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">
                                    {{ __('web/pages.categories.no_results_desc') }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Sidebar START -->
                    <div class="col-lg-3 mt-5 mt-lg-0">
                        <div data-sticky data-margin-top="80" data-sticky-for="767">
                            <!-- Categories -->
                            <div>
                                <h4 class="mb-3">{{ __('web/pages.categories.other_categories') }}</h4>
                                @foreach ($topCategories as $category)
                                    <!-- Category item -->
                                    <div class="text-center mb-3 card-bg-scale position-relative overflow-hidden rounded"
                                        style="background-image:url({{ $category->name == 'other' ? asset('assets/images/default_other_image.jpg') : asset('storage/dashboard/assets/images/categories/' . $category->image) }}); background-position: center left; background-size: cover;">
                                        <div class="bg-dark-overlay-4 p-3 categories-list">
                                            <a href="{{ route('categories.page', $category) }}"
                                                class="stretched-link btn-link fw-bold text-white h5 {{ request()->route('category') == $category->name ? 'active-category' : '' }}">{{ $category->name }}</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <!-- ADV widget START -->
                            <div class="col-12 col-sm-6 col-lg-12 my-4">
                                <a href="#" class="d-block card-img-flash">
                                    <img src="{{ asset('assets/images/adv.png') }}" alt="">
                                </a>
                                <div class="smaller text-end mt-2">{{ __('web/pages.categories.ads_via') }} <a href="#"
                                        class="text-body-secondary"><u>Bootstrap</u></a></div>
                            </div>
                            <!-- ADV widget END -->
                        </div>
                    </div>
                    <!-- Sidebar END -->
                </div> <!-- Row end -->
            </div>
        </section>
        <!-- =======================
     Main content END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/sticky-js/sticky.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/categories-page.js') }}"></script>
@endsection