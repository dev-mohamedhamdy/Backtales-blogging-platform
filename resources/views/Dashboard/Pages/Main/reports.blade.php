@extends('Dashboard.layout')
@section('title', 'User Reports | Dashboard')
@section('description', 'Generate and review detailed system reports, monitor performance metrics, and analyze data logs.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
     Main content START -->
        <section class="position-relative pt-0">
            <div class="container bg-light">

                <!-- Page Header START -->
                <div class="row mb-4">
                    <div class="col-lg-12 mx-auto">

                        <div class="border-0 rounded-3 p-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                <!-- Title + Description -->
                                <div>
                                    <h4 class="mb-1 fw-bold">
                                        Reports Management
                                    </h4>
                                    <p class="mb-0 text-muted">
                                        Review and manage user reports on comments. You can take actions such as ignoring
                                        reports, banning users, or removing inappropriate content to maintain community
                                        standards.
                                    </p>
                                </div>

                                <span
                                    class="badge reports-count-container fs-6 px-3 py-2 {{ count($reports) == 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    <i class="bi bi-flag"></i>
                                    <span class="reports-count">{{ count($reports) }}</span> Reports
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Page Header END -->

                <div class="row">
                    <!-- Main Reports START -->
                    <div class="col-lg-9 mx-auto posts-body mt-3 reports">
                        @include('Dashboard/components/Pages/report-items')
                    </div>
                    <!-- Main Reports END -->
                </div>

            </div>
        </section>
        <!-- =======================
     Main content END -->
        @include('Dashboard.components.bootstrap-modal')
        @include('notify::components.notify')
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-update-status" content="{{ route('user.update.status') }}">
    <meta name="reports-ignore-report" content="{{ route('reports.ignore.report') }}">
    <meta name="reports-delete-comment" content="{{ route('reports.delete.comment') }}">
@endsection

@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
<script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>
<script src="{{ asset('assets/js/reports.js') }}"></script>
@endsection
