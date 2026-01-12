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
</head>
<body>
	<main>

		<div class="block-navigation">
			<div class="block-navigation__header">
				<a href="{{ route('dashboard.index') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
					<span class="fs-4">{{ config('app.name') }}</span>
				</a>
			</div>
			<div class="block-navigation__body">

				<div class="user-info">
					<a href="#"><strong>{{ Auth::user()->name }}</strong></a>
				</div>

				<!-- Sidebar Menu -->
                <nav>
                    <ul class="navigation__list">
                        <li class="navigation__item {{ Request::routeIs('admin.import.boss.add') ? 'active' : '' }}">
                            <a href="{{ route('admin.import.boss.add') }}" class="navigation__link">Добавление боссов</a>
                        </li>
                        <li class="navigation__item {{ Request::routeIs('admin.import.boss.getDownload') ? 'active' : '' }}">
                            <a href="{{ route('admin.import.boss.getDownload') }}" class="navigation__link">Выгрузка боссов</a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->

			</div>
		</div>

		<section class="block-content">
			<div class="container-fluid">
				@yield("content")
			</div>
		</section>

	</main>

	
</body>
</html>
