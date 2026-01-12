@extends('layouts.manager')

@section("content")
	<div class="row">
		<div class="col-12 col-lg-6">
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

			<form method="get" action="{{ route('admin.import.boss.download') }}" enctype="multipart/form-data">
				@csrf

                <select name="game">
                    @foreach($games as $game)
                    <option value="{{$game->id}}">{{ $game->name }}</option>
                    @endforeach
                </select>
				
				<button type="submit" class="btn btn-primary">Получить файл</button>
			</form>
		</div>
	</div>
@endsection