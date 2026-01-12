@extends('layouts.empty')

@section('content')
<div class="form-wrapper">
    <form class="form" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-header">
            <h2 class="form__title">RespawnPulse</h2>
            <p>Регистрация</p>
        </div>

        <div class="form-group-wrapper">

            <div class="form-group">
                <label>Логин</label>
                <input type="text" class="form-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Логин">
                @error('name')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email">
                @error('email')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label>Пароль</label>
                <input type="password" class="form-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Введите пароль">
                @error('password')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label>Подтвердите пароль</label>
                <input type="password" class="form-input" name="password_confirmation" required autocomplete="new-password" placeholder="Подтвердите пароль">
            </div>
        </div>

        <div class="form-group-wrapper">
            <button type="submit" class="btn-main btn-main-lg">Зарегистрироваться</button>
        </div>
    </form>
    <div class="form-btns">
        @if (Route::has('login'))
            <a class="btn-link" href="/">Есть аккаунта? Вход</a>
        @endif
    </div>
</div>
@endsection
