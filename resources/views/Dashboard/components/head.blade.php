<head>
    <title>@yield('title', 'Back Tales - Dashboard')</title>

    <!-- =========================
  Meta tags
 ========================= -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="@yield('description', $webSettings->meta_description)">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#010409">
    <meta name="_token" content="{{ csrf_token() }}">
    <meta name="user_id" content="{{ auth()->guard('admin')->user()?->id }}">
    <meta name="message_update_status" content="{{ route('contact.message.update.status') }}">
    <meta name="contact_inbox" content="{{ route('contact.inbox') }}">

    <!-- =========================
   Fonts (Optimized)
 ========================= -->
    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Async load (non-blocking) -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;700&family=Rubik:wght@400;500;700&display=swap"
        media="print" onload="this.media='all'">

    <!-- Fallback -->
    <noscript>
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;700&family=Rubik:wght@400;500;700&display=swap">
    </noscript>

    <!-- =========================
 Icons (CRITICAL)
 ========================= -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/all.min.css') }}">


    <!-- =========================
  NON-CRITICAL CSS (defer)
 ========================= -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/all.min.css') }}" media="print"
        onload="this.media='all'">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendor/apexcharts/css/apexcharts.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/night-owl.min.css"
        media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/vendor/overlay-scrollbar/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/tiny-slider/tiny-slider.css') }}">

    <!-- fallback -->
    <noscript>
        <link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/vendor/tiny-slider/tiny-slider.css') }}">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/night-owl.min.css">
        <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
    </noscript>

    <!-- Laravel Notify -->
    @notifyCss

    <!-- =========================
  CRITICAL CSS
 ========================= -->
    <link rel="stylesheet"
        href="{{ request()->segment(1) == 'en' ? asset('assets/css/style.css') : asset('assets/css/style-rtl.css') }}"
        as="style" onload="this.onload=null;this.rel='stylesheet'">

    <noscript>
        <link rel="stylesheet"
            href="{{ request()->segment(1) == 'en' ? asset('assets/css/style.css') : asset('assets/css/style-rtl.css') }}">
    </noscript>

    <!-- =========================
  Scripts
 ========================= -->
    <!-- Dark mode -->
    <script src="{{ asset('assets/js/dark-mode.js') }}" defer></script>
    <!-- Pusher -->
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script src="{{ asset('assets/js/pusher-connection.js') }}"></script>

    <!-- Favicon -->
    <link rel="shortcut icon"
        href="{{ $webSettings->favicon ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->favicon) : asset('assets/images/favicon.jpg') }}">
</head>
