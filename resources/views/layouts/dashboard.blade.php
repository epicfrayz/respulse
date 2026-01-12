<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $seo['title'] ?? ( config('app.name') . " - Оповещение о респавне боссов") }}</title>
    <meta name="description" content="{{ $seo['description'] ?? (config('app.name') . ' - это приложение для удобного отслеживания респавнов боссов для игрока или гильдии' ) }}">
	<link type="image/x-icon" href="/favicon.ico" rel="shortcut icon">

	@vite([
		'resources/css/library/bootstrap.min.css',
		'resources/css/app.css',
		'resources/js/app.js'
	])
	<script>
		const globalAppData = {
			timer: {},
			timerItems: []
		};
	</script>
</head>
<body>

	<div class="dashboard-page">
		<header class="dashboard-header">

			<div>
				<div class="widget-logo">
					<a href="{{ route('dashboard.index') }}">{{ config('app.name')  }}</a>
				</div>
				
				@include("includes.feed.sidebar")
			</div>

			<div class="widget-user-wrapper">
				<div class="dropdown">
					<a class="widget-user dropdown-toggle" href="№" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
						<img src="/images/template-no-image.png" alt="">
						<span>{{ Auth::user()->name }}</span>
					</a>
					<ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser">
						<li><a class="dropdown-item" href="{{ route('profile.edit') }}">Настройки</a></li>
						<li><hr class="dropdown-divider"></li>
						<a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Выйти</a>

						<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
							@csrf
						</form>
					</ul>
				</div>
			</div>

		</header>
		<header class="dashboard-header_mobile">

			<div class="widget-logo">
				<a href="{{ route('dashboard.index') }}">{{ config('app.name')  }}</a>
			</div>

			@include("includes.feed.sidebar")

			<a class="widget-user" href="{{ route('profile.edit') }}">
				<img src="/images/template-no-image.png" alt="">
				<span>{{ Auth::user()->name }}</span>
			</a>

		</header>
		<main class="dashboard-content">
			<div class="dashboard-content-container">
				@yield("content")
			</div>
		</main>
	</div>

	<div class="notification notification_page js-block-notification"></div>
	@stack('scripts')
</body>
</html>
