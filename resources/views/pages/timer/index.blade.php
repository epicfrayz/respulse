@extends('layouts.dashboard')

@section("content")

	<h1 class="page-title">{{ $pageTitle }}</h1>

	@if (session('status'))
		<div class="alert alert-{{ session('typeStatus') }}">
			<div>Статус:</div>
			<div>
				{{ session('status') }}
			</div>
		</div>
	@endif

	<div class="block-action">
		<div class="action-item">
			<div class="action-item__icon">+</div>
			<span class="action-item__title">Создать</span>
			<p class="action-item__text">Создайте новый таймер для отслеживания респов боссов.</p>
			<a href="{{ route('dashboard.timer.create') }}" class="action-item__link"></a>
		</div>
		<div class="action-item">
			<div class="action-item__icon">+</div>
			<span class="action-item__title">Присоединиться</span>
			<p class="action-item__text">Если у вас есть инвайт уже существующего таймера, то можете присоединиться к нему.</p>
			<button class="action-item__link" type="button" data-bs-toggle="modal" data-bs-target="#modal-plus-invite"></button>
		</div>
	</div>

	<div class="block-timer-info-wrapper">
		@foreach($timers as $timer)
			<div class="block-timer-info">
				<a href="{{ route('dashboard.timer.show', $timer->timerId) }}">
					<div class="block-timer-info__preview">
						<img src="{{ asset('storage/' . $timer->gameImage) }}" alt="">
					</div> 
					<div class="block-timer-info__card-body"> 
						<p class="card-text">{{ $timer->timerName }}</p> 
						<p class="card-text">{{ $timer->gameName }}</p>
						<div class="d-flex justify-content-between align-items-center pt-2"> 
							<div class="btn-group w-100"> 
								<button type="button" class="btn-main">Открыть</button> 
							</div>
						</div> 
					</div> 
				</a>
			</div>
		@endforeach
	</div>

	<div class="modal fade" id="modal-plus-invite" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<form class="modal-content" action="{{ route('dashboard.timer.invite.add') }}" method="POST">
				@csrf

				<div class="modal-header">
					<h2 class="modal-title fs-5">Присоединиться к таймеру</h2>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="form-group-wrapper mb-3">
						<div class="form-group">
							<label for="invite-code">Code:</label>
							<input name="invite-code" type="text" class="form-input" id="invite-code" placeholder="fdrh4yee">
						</div>
						<button type="submit" class="btn-main btn-main-lg">Присоединиться</button>
					</div>
				</div>
			</form>
		</div>
	</div>

@endsection