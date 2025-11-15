@extends('Dashboard.layout')
@section('main')
<main>
    <div class="container suspended-container">
        <div class="d-flex content">
            <div class="img-box">
                <img src="{{ asset('assets/images/blog/pages/access-denied.png') }}" alt="access-denied.png">
            </div>
            <div class="text-box">
                <h1>Your account is suspended</h1>
                <p>Your account has been suspended by the owner. You cannot perform any activities at this time. You can contact the owner to reactivate your account.</p>
            </div>
        </div>
    </div>
</main>

@endsection


@section('scripts')
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection

