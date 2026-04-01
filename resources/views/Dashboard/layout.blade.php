<!DOCTYPE html>
@yield('html')
<html lang="{{ request()->segment(1) }}" dir="{{ request()->segment(1) == 'en'?'ltr':'rtl' }}">
@include('Dashboard.components.head')
<body class="{{ auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->role, ['admin', 'owner']) ? 'trusted-admin' : '' }}">
@include('Dashboard.components.header')

@yield('main')

@include('Dashboard.components.footer')

@include('Dashboard.components.global-scripts')

</body>
</html>