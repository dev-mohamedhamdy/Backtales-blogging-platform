@extends('Web.layout')
@section('title', __('web/pages.tag.page_title', ['tag' => $tag->name, 'app_name' => config('app.name')]))
@section('description', __('web/pages.tag.page_description', ['tag' => $tag->name, 'app_name' => config('app.name')]))
@section('author', config('app.name'))

@section('og-title', __('web/pages.tag.og_title', ['tag' => $tag->name, 'app_name' => config('app.name')]))
@section('og-description', __('web/pages.tag.og_description', ['tag' => $tag->name]))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.tag.og_title', ['tag' => $tag->name, 'app_name' => config('app.name')]))
@section('twitter-description', __('web/pages.tag.og_description', ['tag' => $tag->name]))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
         Inner intro START -->
        <section class="pt-4">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-md-8">
                        <div class="display-1 text-primary">#{{ $tag->name }}</div>
                        <p>{{ __('web/pages.tag.posts_in_tag', ['count' => count($posts)]) }}</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
         Inner intro END -->

        <!-- =======================
         Main content START -->
        <section class="position-relative pt-0">
            <div class="container" data-sticky-container>
                <div class="row">
                    <!-- Main Post START -->
                    <div class="col-12 posts-body position-relative">

                        @include('Web.components.Pages.posts-tag')

                        <!-- Skeleton Overlay -->
                        <div class="row gy-4 page-loader d-none">

                            @for ($i = 0; $i < 20; $i++)
                                <div class="col-12">
                                    <div class="card border-0">

                                        <!-- Image -->
                                        <div class="skeleton-img large"></div>

                                        <div class="card-body px-0 pt-3">
                                            <div class="skeleton-text title"></div>
                                            <div class="skeleton-text"></div>
                                            <div class="skeleton-text short"></div>

                                            <div class="d-flex align-items-center mt-3">
                                                <div class="skeleton-avatar"></div>
                                                <div class="skeleton-text author ms-3"></div>
                                                <div class="skeleton-text date ms-3"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endfor

                        </div>
                    </div>
                    <!-- Main Post END -->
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
<script src="{{ asset('assets/js/tag-page.js') }}"></script>
@endsection