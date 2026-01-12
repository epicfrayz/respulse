@extends('layouts.home')

@section('content')

    <div class="main-page__welcome">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-9">
                    <div class="main-page__welcome-info">
                        <h1>Respawn Pulse</h1>
                        <p>Создавайте, присоединяйтесь, отслеживайте респавн боссов и мировых событий в любимых играх вместе с комьюнити.</p>
                        @if( Auth::check() )
                            <a href="{{ route('dashboard.index') }}" class="btn-main btn-main-lg btn-main-mw-270">dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-main btn-main-lg btn-main-mw-270">Войти</a>
                        @endif
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="main-page-background" style="background-image: url('{{ asset('storage/welcome.png') }}')"></div>
    </div>

    <div class="main-page__block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-6 pb-3 pb-lg-0">
                    <h2 class="text-center">Поддержка игр</h2>
                    <p class="text-center">Если вы играете в проект, которого нет в нашей базе, то сообщите нам и мы его добавим в кратчайшие сроки</p>
                </div>
                <div class="col-12">
                    <div class="list-games">
                        <div class="list-games__item">
                            <img src="{{ asset('storage/images/games/karos/preview.png') }}" alt="karos таймер">
                        </div>
                        <div class="list-games__item">
                            <img src="{{ asset('storage/images/games/royal%20quest/preview.png') }}" alt="Royal quest таймер">
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-page__line"></div>
        </div>
    </div>

    <div class="main-page__block">
        <div class="container">
            <div class="row justify-content-center pb-5 mb-4">
                <div class="col-12 col-lg-6 pb-3 pb-lg-0">
                    <h2>Удобный интерфейс</h2>
                    <ul class="main-page__list pb-5 mb-3">
                        <li>Управление респавном 1 кнопкой</li>
                        <li>Указание нужного времени через детальное редактирование респа</li>
                        <li>Просмотр истории изменений</li>
                        <li>Выбор даты через симуляцию респа</li>
                        <li>Дата и время отображается в зависимости от вашего часавого пояса</li>
                    </ul>
                    <img src="{{ asset('storage/images/Rectangle160.png') }}" alt="интерфейс таймера">
                </div>
                <div class="col-12 col-lg-6">
                    <img src="{{ asset('storage/images/image%2076.png') }}" alt="Подробнее об элементе таймера">
                    
                </div>
            </div>
            <div class="main-page__line"></div>
        </div>
    </div>

    <div class="main-page__block">
        <div class="container">
            <div class="row justify-content-center pb-5 mb-4 pb-3 pb-lg-0">
                <div class="col-12 col-lg-6">
                    <img src="{{ asset('storage/images/image%2075.png') }}" alt="Детальная настройка таймера">
                </div>
                <div class="col-12 col-lg-6">
                    <h2>Детальная настройка таймера</h2>
                    <p>Выбор нужных боссов для отслеживания</p>
                </div>
            </div>
            <div class="main-page__line"></div>
        </div>
    </div>

    <div class="main-page__block">
        <div class="container">
            <div class="row justify-content-center pb-5 mb-4">
                <div class="col-12 col-lg-6 pb-3 pb-lg-0">
                    <h2>Уведомление</h2>
                    <p>За 10 минут и 1 минуту вам придет уведомление в telegram bot</p>
                </div>
                <div class="col-12 col-lg-6">
                    <img src="{{ asset('storage/images/Group%2038.png') }}" alt="За 10 минут и 1 минуту вам придет уведомление в telegram bot">
                </div>
            </div>
        </div>
    </div>
@endsection
