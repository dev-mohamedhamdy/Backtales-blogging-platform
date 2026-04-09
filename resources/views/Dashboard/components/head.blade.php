<head>
	<title>Blogzine - Blog and Magazine Bootstrap 5 Theme</title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Webestica.com"> <!-- Author Name -->
	<meta name="title" content="Bootstrap based"> <!-- SEO Title -->
	<meta name="description" content="Bootstrap based News, Magazine and Blog Theme"> <!-- Page Description -->
	<meta name="keywords" content="laravel, livewire, mysql, php"> <!-- Keywords -->
	<meta property="og:title" content="The best website to learn Laravel"> <!-- Social Media Title -->
	<meta property="og:description" content="A comprehensive website to learn Laravel and Livewire in a practical way."> <!-- Social Media Description -->
	<meta property="og:image" content="{{ asset('storage/meta_images/meta.jpg') }}"> <!-- Social Media Image -->
	<meta property="og:url" content="https://example.com"> <!-- Social Media URL -->
	<meta property="og:type" content="website"> <!-- Open Graph Type: 
		$ogTypes = [
			'website',
			'article',
			'blog',
			'book',
			'video.movie',
			'video.episode',
			'video.tv_show',
			'video.other',
			'music.song',
			'music.album',
			'music.playlist',
			'product'
		];
	-->
	<meta name="theme-color" content="#9210e3"> <!-- Author Name -->

	<!-- Dark mode -->
	<script>
		const storedTheme = localStorage.getItem('theme')
 
		const getPreferredTheme = () => {
			if (storedTheme) {
				return storedTheme
			}
			return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'light'
		}

		const setTheme = function (theme) {
			if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
				document.documentElement.setAttribute('data-bs-theme', 'dark')
			} else {
				document.documentElement.setAttribute('data-bs-theme', theme)
			}
		}

		setTheme(getPreferredTheme())

		window.addEventListener('DOMContentLoaded', () => {
		    var el = document.querySelector('.theme-icon-active');
			if(el != 'undefined' && el != null) {
				const showActiveTheme = theme => {
				const activeThemeIcon = document.querySelector('.theme-icon-active use')
				const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
				const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

				document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
					element.classList.remove('active')
				})

				btnToActive.classList.add('active')
				activeThemeIcon.setAttribute('href', svgOfActiveBtn)
			}

			window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
				if (storedTheme !== 'light' || storedTheme !== 'dark') {
					setTheme(getPreferredTheme())
				}
			})

			showActiveTheme(getPreferredTheme())

			document.querySelectorAll('[data-bs-theme-value]')
				.forEach(toggle => {
					toggle.addEventListener('click', () => {
						const theme = toggle.getAttribute('data-bs-theme-value')
						localStorage.setItem('theme', theme)
						setTheme(theme)
						showActiveTheme(theme)
					})
				})

			}
		})
		
	</script>

	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

	<!-- Google Font -->
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;700&family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">
	
	<!-- Plugins CSS -->
	<!-- laravel notify -->
	@notifyCss
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendor/font-awesome/css/all.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendor/apexcharts/css/apexcharts.css') }}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/night-owl.min.css">
	<link rel="stylesheet" type="text/css" href="https://cdn.quilljs.com/1.3.7/quill.snow.css" />
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendor/overlay-scrollbar/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendor/tiny-slider/tiny-slider.css') }}">
	<!-- Theme CSS -->
	@if (isset($ignoreTranslate))
		<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
	@else
		<link rel="stylesheet" type="text/css" href="{{ request()->segment(1) == 'en'? asset('assets/css/style.css'):asset('assets/css/style-rtl.css') }}">
	@endif
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

	<style>
		.notify{
			z-index: 1111 !important;
		}
	</style> 

	@if (request()->is('ar/*'))
		<style>
		.notify .items-start {
			gap:15px
		}
		.notify .items-start .ml-4 {
			margin-left: 0 !important;
		}
		</style>
	@endif
	<meta name="_token" content="{{ csrf_token() }}">
	<meta name="user_id" content="{{ auth()->guard('admin')->user()?->id }}">
	<meta name="message_update_status" content="{{ route('contact.message.update.status') }}">
	<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
	<script src="{{ asset('assets/js/pusher-connection.js') }}"></script>
</head>