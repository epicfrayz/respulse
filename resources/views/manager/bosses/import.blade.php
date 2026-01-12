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

			<form method="post" action="{{ route('admin.import.boss.store') }}" enctype="multipart/form-data">
				@csrf

				<div class="mb-3">
					<label for="formFileLg" class="form-label">Выберите файл</label>
  					<input class="form-control form-control-lg" id="formFileLg" type="file" name="file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
				</div>
				
				<button type="submit" class="btn btn-primary">Импортировать</button>
			</form>
		</div>
	</div>
@endsection