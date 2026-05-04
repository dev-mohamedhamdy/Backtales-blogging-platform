@extends('Dashboard.layout')
@section('title', 'Suspended Accounts | Dashboard')
@section('description', 'Manage and review restricted or banned user accounts and monitor suspension logs.')
@section('main')
    <main>
        <div class="container suspended-container">
            <div class="d-flex content">
                <div class="img-box">
                    <img src="{{ asset('assets/images/blog/pages/access-denied.png') }}" alt="access-denied.png">
                </div>
                <div class="text-box">
                    <h1>{{ __('dashboard/admins.admin-suspended.title') }}</h1>
                    <p>{{ __('dashboard/admins.admin-suspended.content') }}</p>
                </div>
            </div>
        </div>
    </main>

@endsection


@section('scripts')
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
