{{-- Global Scripts START --}}

    <!-- Template Functions -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
    <script src="{{ asset('assets/js/functions.js') }}"></script>
    <!-- Laravel Notify -->
    @notifyJs
    <script>
        $('.notify').removeClass('items-end').addClass('items-start');
    </script>
    <script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>

{{-- Global Scripts END --}}