<!DOCTYPE html>
<html lang="en">
@include('Dashboard.components.head')
<body>
@include('Dashboard.components.header')

@yield('main')

@include('Dashboard.components.footer')

@yield('scripts')

</body>
</html>