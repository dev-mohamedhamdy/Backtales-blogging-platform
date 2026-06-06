<head>
    <title>@yield('title', 'Back Tales - blog')</title>

    <!-- =========================
  Meta tags
 ========================= -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="author" content="@yield('author', config('app.name'))">
    <meta name="description" content="@yield('description', $webSettings->meta_description)">
    @yield('tags')
    <meta property="og:title" content="@yield('og-title', 'Back Tales')">
    <meta property="og:description" content="@yield('og-description', $webSettings->meta_description)">
    <meta property="og:image" content="@yield('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og-type', 'website')">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter-title', 'Back Tales')">
    <meta name="twitter:description" content="@yield('twitter-description', $webSettings->meta_description)">
    <meta name="twitter:image" content="@yield('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))">
    <meta name="theme-color" content="#010409">

    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="shortcut icon"
        href="{{ $webSettings->favicon ? asset('storage/dashboard/assets/images/web-setting/' . $webSettings->favicon) : asset('assets/images/favicon.jpg') }}">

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
    <link rel="stylesheet" href="{{ asset('assets/vendor/tiny-slider/tiny-slider.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/night-owl.min.css"
        media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css" media="print" onload="this.media='all'">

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
</head>
