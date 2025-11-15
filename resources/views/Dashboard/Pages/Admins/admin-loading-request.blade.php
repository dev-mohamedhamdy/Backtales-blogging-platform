@extends('Dashboard.layout')
@section('main')
<main>
    <div class="container suspended-container">
        <div class="d-flex content">
            <div class="img-box">
                <img src="{{ asset('assets/images/blog/pages/loading.png') }}" alt="access-denied.png">
            </div>
            <div class="text-box">
                <h1>I received your request</h1>
                <p>The owner will review your request as soon as possible. Have a nice day.</p>
            </div>
        </div>
    </div>
</main>

@endsection


@section('scripts')
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection

