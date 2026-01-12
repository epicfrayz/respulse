<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $seo['title'] ?? ( config('app.name') . " - Оповещение о респавне боссов") }}</title>
    <meta name="description" content="{{ $seo['description'] ?? (config('app.name') . ' - это приложение для удобного отслеживания респавнов боссов для игрока или гильдии' ) }}">
	<link type="image/x-icon" href="/favicon.ico" rel="shortcut icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    @vite([
		'resources/css/library/bootstrap.min.css',
        'resources/css/app.css'
    ])

</head>
<body class="main-page">

    <main class="main-page__content main-page__content_empty">
        @yield('content')
        <div class="main-page-background" style="background-image: url('{{ asset('storage/welcome.png') }}')"></div>
    </main>

</body>
</html>
