@extends('layouts.dashboard')

@section("content")
    
    <div class="row">
        <div class="col-12 py-3">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('isTelegramUserCode'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('isTelegramUserCode') }}
                    </div>
                @endif

                <div class="card mb-3">
                    <div class="card-header">Редиктирование профиля</div>

                    <div class="card-body">

                        <div>
                            <div class="form-group row mb-3">
                                <label for="name" class="col-md-4 col-form-label text-md-right">Имя</label>

                                <div class="col-md-6">
                                    <span>{{ $user->userName }}</span>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="userEmail" class="col-md-4 col-form-label text-md-right">Email</label>

                                <div class="col-md-6">
                                    {{ $user->userEmail }}
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="password" class="col-md-4 col-form-label text-md-right">Новый пароль</label>

                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-input @error('password') is-invalid @enderror" name="password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-right">Новый пароль повторно</label>

                                <div class="col-md-6">
                                    <input id="password-confirm" type="password" class="form-input"name="password_confirmation">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">Уведомления</div>

                    <div class="card-body">
                        
                        <div class="mb-3">
                            <p>1. Подключиться к боту telegram <a href="https://t.me/qp_timer_bot">@qp_timer_bot</a>.</p>
                            <p>2. Ввести команду /start. Бот вам пришлет личный код для подключения. Никому не передавайте этот код!</p>
                            <p>3. Теперь необходимо ввести код в поле ниже. Если надпись сменила цвет текста на зеленый, то вы подключили уведомления.</p>
                            <p>*Если вам необходимо обновить код то введите команду /code в боте для генерации нового кода. Старый код будет удален из системы.</p>
                        </div>

                        <div class="form-group row mb-3">
                            <div class="col-md-4 py-0">
                                <div class="alert {{ $user->telegramIsActive ? 'alert-success' : 'alert-danger' }} m-0" role="alert">Telegram bot уведомления {{ $user->telegramIsActive ? '(вкл)' : '(выкл)' }}</div>
                            </div>

                            <div class="col-md-6">
                                <input type="text" class="form-input @error('telegramUserCode') is-invalid @enderror" name="telegramUserCode" placeholder="telegram code">

                                @error('telegramUserCode')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-0 justify-end">
                    <div class="col-md-6">
                        <button type="submit" class="btn-main btn-main-lg">Сохранить</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection