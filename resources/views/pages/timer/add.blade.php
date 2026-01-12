@extends('layouts.dashboard')

@section("content")

	<h1 class="page-title">Создание таймера</h1>

    <div class="row">
        <div class="col-12">
            <div class="block-action">
                <div class="action-item">
                    <a href="{{ route('dashboard.timer.index') }}" class="btn-main">Назад</a>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger mt-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="form-create" method="post" action="{{ route('dashboard.timer.store') }}">
                @csrf
                <div class="form-group">
                    <label for="exampleInputEmail1">Название</label>
                    <input class="form-input" type="text" name="name" id="exampleInputEmail1">
                </div>
                @if($games)
                    <div class="form-group">
                        <label>Игра</label>
                        <select name="game_id" class="form-select">
                            @foreach($games as $index => $game)
                                <option value="{{ $game->id }}" {{ $index == 0 ? 'selected' : ''}}>{{ $game->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Кол-во серверов\каналов</label>
                        <input class="form-input" type="number" name="count_servers_in_game" value="1" min="1">
                    </div>
                @endif
                
                <button type="submit" class="btn-main btn-main-lg">Создать</button>
            </form>
        </div>
    </div>
@endsection