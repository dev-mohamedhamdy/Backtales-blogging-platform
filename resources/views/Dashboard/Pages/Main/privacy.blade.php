@extends('Dashboard.layout')
@section('title', __('dashboard/main.privacy.page_title'))
@section('description', __('dashboard/main.privacy.page_description'))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <section class="position-relative pt-0">
            <div class="container">

                <div class="bg-success bg-opacity-10 rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden mt-2">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">{{ __('dashboard/main.privacy.header_title') }}</h2>
                            <p class="text-muted mb-3">{{ __('dashboard/main.privacy.header_desc') }}</p>
                        </div>
                        <div class="col-md-4 text-center d-none d-md-block">
                            <i class="bi bi-shield-lock text-success" style="font-size: 80px;"></i>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <h5 class="fw-bold mb-3">{{ __('dashboard/main.privacy.section_1_title') }}</h5>
                    <p class="text-muted">
                        {{ __('dashboard/main.privacy.section_1_desc') }}
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">{{ __('dashboard/main.privacy.section_2_title') }}</h5>
                    <p class="text-muted">
                        {{ __('dashboard/main.privacy.section_2_desc') }}
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">{{ __('dashboard/main.privacy.section_3_title') }}</h5>
                    <p class="text-muted">
                        {{ __('dashboard/main.privacy.section_3_desc') }}
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">{{ __('dashboard/main.privacy.section_4_title') }}</h5>
                    <p class="text-muted">
                        {{ __('dashboard/main.privacy.section_4_desc') }}
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">{{ __('dashboard/main.privacy.section_5_title') }}</h5>
                    <p class="text-muted">
                        {{ __('dashboard/main.privacy.section_5_desc') }}
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">{{ __('dashboard/main.privacy.section_6_title') }}</h5>
                    <p class="text-muted">
                        {{ __('dashboard/main.privacy.section_6_desc') }}
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">{{ __('dashboard/main.privacy.section_7_title') }}</h5>
                    <p class="text-muted">
                        {{ __('dashboard/main.privacy.section_7_desc') }}
                    </p>

                </div>

            </div>
        </section>
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection

@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
@endsection