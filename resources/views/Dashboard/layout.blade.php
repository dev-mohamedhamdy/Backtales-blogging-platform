<!DOCTYPE html>
<html lang="en">
@include('Dashboard.components.head')
<body>
@include('Dashboard.components.header')

@yield('main')

@include('Dashboard.components.footer')

@include('Dashboard.components.global-scripts')

@yield('scripts')

</body>
</html>