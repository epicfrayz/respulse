@extends('layouts.empty')

@section('content')
    <div class="form-wrapper">
        <form class="form" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-header">
                <h2 class="form__title">RespawnPulse</h2>
                <p>Вход в систему</p>
            </div>

            <div class="form-group-wrapper">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" class="form-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Пароль">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="form-group-wrapper">
                <button type="submit" class="btn-main btn-main-lg">Войти</button>
            </div>
        </form>
        <div class="form-btns">
            @if (Route::has('register'))
			    <a class="btn-link" href="{{ route('register') }}">Еще нет аккаунта? Регистрация</a>
            @endif
		</div>
    </div>
@endsection
