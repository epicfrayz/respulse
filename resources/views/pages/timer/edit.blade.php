@extends('layouts.dashboard')

@section("content")

	<h1 class="page-title">{{ $pageTitle }}</h1>

	<div class="block-action">
		<div class="action-item">
			<a href="{{ route('dashboard.timer.show', $timer->id) }}" class="btn-main">Назад</a>
		</div>
	</div>
	
	<div class="row">
		<div class="col-12">
			@if (session('status'))
				<div class="alert alert-{{ session('typeStatus') }}">
					<div>Статус:</div>
					<div>
						{{ session('status') }}
					</div>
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
		</div>
	</div>

	<div class="row pb-4">
		<div class="col-12">

				<ul class="nav nav-pills" id="pills-tab" role="tablist">
					<li class="nav-item" role="presentation">
						<button class="nav-link active" id="pills-other-tab" data-bs-toggle="pill" data-bs-target="#pills-other" type="button" role="tab" aria-controls="pills-other" aria-selected="true">Общее</button>
					</li>
					<li class="nav-item" role="presentation">
						<button class="nav-link" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="false">Элементы таймера</button>
					</li>
					<li class="nav-item" role="presentation">
						<button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Пользователи</button>
					</li>
					<li class="nav-item" role="presentation">
						<button class="nav-link" id="pills-invite-tab" data-bs-toggle="pill" data-bs-target="#pills-invite" type="button" role="tab" aria-controls="pills-invite" aria-selected="false">Инвайты</button>
					</li>
				</ul>
				<div class="tab-content pt-3" id="pills-tabContent">
					<div class="tab-pane show active" id="pills-other" role="tabpanel" aria-labelledby="pills-other-tab">
						<form method="post" action="{{route('dashboard.timer.update', $timer->id)}}">
			
							@csrf
							@method('PUT')
							<input type="hidden" name="formType" value="other">

							<div class="form-group mb-3">
								<label for="edit-count-servers-game">Кол-во серверов</label>
								<input class="form-input" id="edit-count-servers-game" type="number" min="1" name="count_servers_game" value="{{$timer->count_servers_game}}">
							</div>

							<hr class="my-5">

							<div class="pt-3 d-flex gap-2">
								<button type="submit" class="btn-main btn-main-lg">Сохранить</button>
								<a href="{{ route('dashboard.timer.show', $timer->id) }}" class="btn-main btn-main-lg">Назад</a>
							</div>
						</form>
					</div>
					<div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
						<form method="post" action="{{route('dashboard.timer.update', $timer->id)}}">
			
							@csrf
							@method('PUT')
							<input type="hidden" name="formType" value="bosses">

							<div class="component-table-wrapper">
								<div class="component-table">

									<div class="component-table__header">
										<div class="component-table__row">
											<div class="component-table__col">
												<input class="form-control js-search-boss" type="search" name="searchName" placeholder="введите название монстра">
											</div>
										</div>
									</div>

									<div class="component-table__body component-table__body_50">
										@foreach($bosses as $boss)
											<div
												class="
													component-table__row 
													component-table__row_name
													js-container-boss 
													{{ $boss->checked ? 'component-table__row_selected' : ''}}
												"
												data-name="{{ $boss->name }}" 
												data-id="{{ $boss->index_server }}_{{ $boss->id }}">
												<div class="component-table__row-header d-flex align-items-center justify-content-start">
													<input class="w-auto mr-2" type="checkbox" name="boss[]" value="{{ $boss->index_server }}_{{ $boss->id }}" {{ $boss->checked ? 'checked' : ''}}>
													<span class="timer-item__title">{{ $boss->name }}</span>
												</div>
												<div class="component-table__row-wrapper">
													<div class="component-table__col component-table__col_img">
														<img src="{{ $boss->image }}" alt="{{ $boss->name }}">
													</div>
													<div class="component-table__col component-table__col_channel">{{ $boss->index_server }}</div>
													<div class="component-table__col">
														<div class="component-respawn-time">
															<div class="component-respawn-time__current">
																<div>{{ $boss->respawn }}</div>
															</div>
														</div>
													</div>
													<div class="component-table__col">{{ $boss->location }}</div>
												</div>
											</div>
										@endforeach
									</div>

								</div>
							</div>

							<hr class="my-5">

							<div class="pt-3 d-flex gap-2">
								<button type="submit" class="btn-main btn-main-lg">Сохранить</button>
								<a href="{{ route('dashboard.timer.show', $timer->id) }}" class="btn-main btn-main-lg">Назад</a>
							</div>
						</form>
					</div>
					<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
						<form method="post" action="{{route('dashboard.timer.update', $timer->id)}}">
			
							@csrf
							@method('PUT')
							
							<input type="hidden" name="formType" value="users">

							<div class="card mt-3">

								<div class="card-header">
									<h3 class="card-title">Список пользователей:</h3>
								</div>

								<!-- /.card-header -->
								<div class="card-body table-responsive p-0">
									<table class="table table-hover text-nowrap">
										<thead>
											<tr>
												<th>User</th>
												<th>Date</th>
												<th>Status</th>
												<th>Удалить</th>
											</tr>
										</thead>
										<tbody>
											@foreach($users as $user)
												<tr>
													<td>{{ $user->name }}</td>
													<td></td>
													<td></td>
													<td>
														@if( !$user->isOwner )
															<input type="checkbox" name="deleteUsers[]" value="{{ $user->user_id }}">
														@endif
													</td>
												</tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>

							<hr class="my-5">

							<div class="pt-3 d-flex gap-2">
								<button type="submit" class="btn-main btn-main-lg">Сохранить</button>
								<a href="{{ route('dashboard.timer.show', $timer->id) }}" class="btn-main btn-main-lg">Назад</a>
							</div>
						</form>
					</div>
					
					<div class="tab-pane fade" id="pills-invite" role="tabpanel" aria-labelledby="pills-invite-tab">
						<h2 class="page-title">Создать инвайт</h2>
						<form class="js-invite mb-4" action="{{ route('dashboard.timer.invite') }}">
							@csrf
							@method('post')
							<input name="timerId" type="hidden" value="{{ $timer->id }}">

							<div class="row align-items-end">
								<div class="col-5">
									<div class="form-group">
										<label for="exampleInputEmail1">Email:</label>
										<input name="email" type="email" class="form-input" id="exampleInputEmail1" placeholder="test@gmail.ru">
									</div>
								</div>
								<div class="col-5">
									<button type="submit" class="btn-main btn-main-lg">Отправить инвайт</button>
								</div>
							</div>
							
							<div>
								<!-- small box - bg-success / bg-danger -->
								<div class="js-modal-result-send-invite small-box bg-success p-3 text-white my-4 d-none">
									<div class="inner">
										<p class="text">ff</p>
									</div>
								</div>
							</div>
						</form>

						
						<h2 class="page-title">Список отправленных инвайтов</h2>

						<table class="table">
							<thead>
								<tr>
								<th scope="col">Email</th>
								<th scope="col">Инвайт code</th>
								<th scope="col">Статус</th>
								</tr>
							</thead>
							<tbody class="js-table-invite">
								@foreach($invites as $indexInvite => $valueInvite)
									<tr>
										<td>{{ $valueInvite->email }}</td>
										<td>{{ $valueInvite->code }}</td>
										<td>
											<div class="d-flex align-items-center">
												@if($valueInvite->is_active)
													<span class="circle bg-success"></span>Активировали
												@else
													<span class="circle bg-danger"></span>Не активировали
												@endif
												
											</div>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>

					</div>
				</div>

		</div>
	</div>
@endsection