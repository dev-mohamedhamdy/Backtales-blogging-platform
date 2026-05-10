@extends('Web.layout')
@section('title', __('web/pages.search.page_title', ['query' => request('q')]) . ' | ' . config('app.name'))
@section('description', __('web/pages.search.page_description', ['query' => request('q'), 'app_name' => config('app.name')]))
@section('author', config('app.name'))

@section('og-title', __('web/pages.search.og_title', ['query' => request('q')]))
@section('og-description', __('web/pages.search.og_description', ['query' => request('q'), 'app_name' => config('app.name')]))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.search.og_title', ['query' => request('q')]))
@section('twitter-description', __('web/pages.search.og_description', ['query' => request('q'), 'app_name' => config('app.name')]))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
     Inner intro START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 mx-auto text-center py-5">
                        <span>{{ __('web/pages.search.search_results_for') }}</span>
                        <h2 class="display-5">{{ request()->get('q') }}</h2>
                        <span class="lead">{{ trans_choice('web/pages.search.results_found',count($posts) ,['count' => count($posts)]) }}</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
     Inner intro END -->

        <!-- =======================
     Main content START -->
        <section class="position-relative pt-0">
            <div class="container">
                <div class="row">
                    <!-- Main Post START -->
                    <div class="col-lg-9 mx-auto posts-body">
                        {{-- Loader START --}}
                        <div class="search-loader d-none">
                            @for ($i = 0; $i < 20; $i++)
                                <div class="card border rounded-3 p-4 mb-4 skeleton-card">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-sm-9">
                                            {{-- Category --}}
                                            <div class="skeleton skeleton-badge mb-3"></div>

                                            {{-- Title --}}
                                            <div class="skeleton skeleton-title mb-2"></div>
                                            <div class="skeleton skeleton-title short mb-3"></div>

                                            {{-- Meta --}}
                                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                                <div class="d-flex align-items-center">
                                                    <div class="skeleton skeleton-avatar"></div>
                                                    <div class="skeleton skeleton-text meta ms-2"></div>
                                                </div>
                                                <div class="skeleton skeleton-text date"></div>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="skeleton skeleton-image rounded-3"></div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        {{-- Loader END --}}
                        @include('Web.components.Pages.posts-search-results')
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
@endsection
<script src="{{ asset('assets/js/search-page.js') }}"></script>
@endsection