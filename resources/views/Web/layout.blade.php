<!DOCTYPE html>
@yield('html')
<html lang="{{ request()->segment(1) }}" dir="{{ request()->segment(1) == 'en'?'ltr':'rtl' }}">
@include('web.components.head')
<body>
@include('web.components.header')

@yield('main')

@include('web.components.footer')

@include('web.components.global-scripts')
</body>
</html>