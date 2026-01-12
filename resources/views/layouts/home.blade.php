<!doctype html>
<html lang="ru">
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
	])

    @vite(['resources/css/app.css'])

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=105838930', 'ym');

        ym(105838930, 'init', {ssr:true, clickmap:true, ecommerce:"dataLayer", accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/105838930" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->

</head>
<body class="main-page">

    <header style="display: none;">
        <nav>
            <a href="{{ url('/') }}">{{ config('app.name') }}</a>
            
            <!-- Authentication Links -->
            @guest
                <div>
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}">{{ __('Login') }}</a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">{{ __('Register') }}</a>
                    @endif
                </div>
            @else

                <a class="dropdown-item" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            @endguest
        </nav>
    </header>
    <header class="main-page__header bg-dark text-white">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <div class="widget-logo">
                    <a href="{{ route('dashboard.index') }}">{{ config('app.name')  }}</a>
                </div>

                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                </ul>

                <div class="col-12 col-lg-3 d-flex justify-content-end">
                    @if( Auth::check() )
                        <a href="{{ route('dashboard.index') }}" class="btn-main btn-main-radius-25">dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-outline-light me-2">Регистрация</a>
                        <a href="{{ route('login') }}" class="btn-main btn-main-radius-25">Войти</a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main class="main-page__content">
        @yield('content')
    </main>

    <footer class="main-page__footer bg-dark">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="text-white fw-bold pb-2">Контакты</h2>
                    <p class="text-white pb-1">telegram:  <a href="https://t.me/qpnull">@qpnull</a></p>
                    <p class="text-white">email:  <a href="mailto:tyloname@mail.ru">tyloname@mail.ru</a></p>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
