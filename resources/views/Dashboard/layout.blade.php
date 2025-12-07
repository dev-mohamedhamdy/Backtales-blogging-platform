<!DOCTYPE html>
@yield('html')
<html lang="{{ request()->segment(1) }}" dir="{{ request()->segment(1) == 'en'?'ltr':'rtl' }}">
@include('Dashboard.components.head')
<body>
@include('Dashboard.components.header')

@yield('main')

@include('Dashboard.components.footer')

@include('Dashboard.components.global-scripts')

@yield('scripts')

</body>
</html>