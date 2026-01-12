@extends('layouts.dashboard')

@section("content")

	<h1 class="page-title">{{ $pageTitle }}</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <p class="card-text">- Перенес "инвайт" в раздел редактирования таймера</p>
            <p class="card-text mb-4">- Добавлен список инвайтов, чтобы была возможность отправить вручную</p>
            <img src="{{ asset('storage/images/news/invite.png') }}" alt="img">
            <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group"></div>
                <small class="text-muted">2026.01.07</small>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <p class="card-text">- функционал "очистить" работает корректно</p>
            <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group"></div>
                <small class="text-muted">2026.01.07</small>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <p class="card-text">- Обновлено сообщение в тг боте</p>
            <img src="{{ asset('storage/images/news/tg.png') }}" alt="img">
            <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group"></div>
                <small class="text-muted">2026.01.07</small>
            </div>
        </div>
    </div>

@endsection