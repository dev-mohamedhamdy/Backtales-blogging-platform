@extends('Dashboard.layout')
@section('main')
<main>
    <div class="container suspended-container">
        <div class="d-flex content">
            <div class="img-box">
                <img src="{{ asset('assets/images/blog/pages/loading.png') }}" alt="loading.png">
            </div>
            <div class="text-box">
                <h1>{{ __('dashboard/admins.admin-loading-request.title') }}</h1>
                <p>{{ __('dashboard/admins.admin-loading-request.content') }}</p>
            </div>
        </div>
    </div>
</main>

@endsection


@section('scripts')
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection

