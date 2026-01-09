{{-- Global Scripts START --}}

    <!-- Template Functions -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
    <!-- first scripts -->
    @yield('first-scripts')   

    @if (isset($ignoreTranslate))
        <script src="{{ asset('assets/js/functions.js') }}"></script>
    @else
        <script src="{{ request()->segment(1) == 'en'? asset('assets/js/functions.js'): asset('assets/js/functions-rtl.js') }}"></script>
    @endif

    <!-- Main scripts -->
    @yield('scripts')   

    <!-- Laravel Notify -->
    @notifyJs
    <script>
        $('.notify').removeClass('items-end').addClass('items-start');
    </script>
    <script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>

{{-- Global Scripts END --}}