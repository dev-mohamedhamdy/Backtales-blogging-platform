@extends('Dashboard.layout')
@section('title', __('dashboard/users.email-subscribers.page_title'))
@section('description', __('dashboard/users.email-subscribers.page_description'))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Author list START -->
        <section class="py-4">
            <div class="container">
                <!-- Author list title START -->
                <div class="row g-4 pb-4">
                    <div class="col-12">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="mb-sm-0 h2">{{ __('dashboard/users.email-subscribers.management_title') }}</h1>
                        </div>
                    </div>
                </div>
                <!-- Author list title START -->
                <div class="row g-4">
                    <div class="col-12 subscribers-container">
                        @include('Dashboard.components.Pages.subscribers-table')
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Author list END -->
        @include('Dashboard.components.bootstrap-modal')
        @include('notify::components.notify')
        <meta name="subscription_destroy" content="{{ route('subscription.destroy') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- ======================= JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
    <script src="{{ asset('assets/js/email-subscribers.js') }}"></script>
@endsection