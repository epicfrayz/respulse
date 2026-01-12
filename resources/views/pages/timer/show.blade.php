@extends('layouts.dashboard')

@section("content")

	<div class="">
		<h1 class="page-title">Таймер {{ $timerInfo->name }}</h1>
	</div>

	@if (session('status'))
		<div class="alert alert-{{ session('typeStatus') }}">
			<div>Статус:</div>
			<div>
				{{ session('status') }}
			</div>
		</div>
	@endif

	<div class="timer-big-info">

        <div class="timer-big-info__preview">
            <img src="{{ isset($timerInfo->preview) ? asset('storage/' .$timerInfo->preview) : asset('images/template-no-image.png')}}" alt="">
        </div>

		<div class="timer-big-info__info">
			<p>Название таймера: {{ $timerInfo->name }}</p>
			<p>Игра: {{ $game->name }}</p>
		</div>

		<div class="timer-big-info__actions">
			@if ($timerInfo->user_id == Auth::user()->id)
				<a href="{{ route('dashboard.timer.edit', $timerInfo->id) }}" class="btn-main">Редактировать</a>
			@endif
			<button class="btn-main" type="button" data-bs-toggle="modal" data-bs-target="#modal-boss-histories" data-select-index-server="all">История изменений</button>
		</div>
	</div>

	<div class="component-table-wrapper">
        <div class="component-table">

            <div class="component-table__header">
                <div class="component-table__row">
                    <div class="component-table__col">
                        <input class="form-input js-search-boss" type="search" name="searchName" placeholder="Введите название монстра">
                    </div>
                </div>
            </div>

            <div class="component-table__body">
				@foreach($timerEntities as $timerData)
					<div
						class="
							component-table__row 
							component-table__row_name
							js-container-boss 
							{{  $timerData['state'] ? 'component-table__row_selected' : ''}}
							{{  (!$timerData['state'] && $timerData['datetime']) ? 'component-table__row_paused' : ''}}
						"
						data-name="{{ $timerData['name'] }}" 
						data-boss-id="{{ $timerData['bossId'] }}" 
						data-index-server="{{ $timerData['indexServer'] }}" 
						data-timer-id="{{ $timerInfo->id }}"
						style="order: {{ ($timerData['order'] > 0 && $timerData['state'] == 1) ? $timerData['order'] : '9999999999999999' }};">
						<div class="component-table__row-header">
							<span class="timer-item__title">{{ $timerData['name'] }}</span>
						</div>
						<div class="component-table__row-wrapper">
							<div class="component-table__col component-table__col_img">
								<img src="{{ $timerData['image'] }}" alt="{{ $timerData['name'] }}">
							</div>
							<div class="component-table__col component-table__col_channel">{{ $timerData['indexServer'] }}</div>
							<div class="component-table__col">
								<div class="component-respawn-time">
									<div class="component-respawn-time__current">
										<div class="js-timer" data-date="{{ $timerData['datetime'] }}" data-active="{{ $timerData['state'] }}">00:00:00</div>
										<div class="timer-text">Время респа: <span class="js-timer-text">00:00:00</span></div>
									</div>
								</div>
							</div>
							
							<div class="component-table__col d-flex justify-content-end">
								<div class="container-boss__btns d-flex flex-column align-items-center">
									<form action="{{ route('dashboard.timer.item.add') }}">
										@csrf
										@method('post')
										<input name="timerId" type="hidden" value="{{ $timerInfo->id }}">

										<button class="btn-main btn-main-w-130 js-btn-boss-dead" type="button">Упал</button>
									</form>
									<button 
										class="btn-link" 
										type="button" 
										data-bs-toggle="modal" 
										data-bs-target="#modal-boss-more" 
										data-more-boss-id="{{ $timerData['bossId'] }}"
										data-more-boss-index-server="{{ $timerData['indexServer'] }}">Подробнее</button>
								</div>
							</div>
						</div>
					</div>
				@endforeach
            </div>

        </div>
    </div>

	<div class="modal fade" id="modal-boss-more" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h2 class="modal-title fs-5 js-more-name"></h2>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body container-fluid">
					<div class="row">
						<div class="col-4 col-lg-2">
							<img src="" alt=""  class="js-more-image w-100">
						</div>
						<div class="col-8 col-lg-10">
							<ul>
								<li>Последняя отметка: <span class="js-more-boss-last-date">-</span></li>
								<li>Предыдущая отметка: <span class="js-more-boss-old-date">-</span></li>
								<li>Время респа: <span class="js-more-boss-respawn-date"></span></li>
							</ul>
						</div>
					</div>
					<div class="row row-cols-2 pt-4">
						<div class="col pb-3">
							<form class="js-form-boss-clear" action="{{ route('dashboard.timer.item.clear') }}">
								@csrf
								@method('post')
								<input name="timerId" type="hidden" value="{{ $timerInfo->id }}">

								<button 
									class="btn-main js-btn-boss-clear" 
									type="button" 
									data-more-boss-id="" 
									data-more-boss-index-server="">Очистить</button>
							</form>
						</div>
						<div class="col pb-3">
							<button 
								class="btn-main js-btn-boss-rewrite" 
								type="button" 
								data-bs-toggle="modal" 
								data-bs-target="#modal-boss-rewrite" 
								data-more-boss-id=""
								data-more-boss-index-server="">Переписать</button>
						</div>
						<div class="col pb-3">
							<button 
								class="btn-main" 
								type="button" 
								data-bs-toggle="modal" 
								data-bs-target="#modal-boss-histories"
								data-more-boss-id=""
								data-more-boss-index-server="">История изменений</button>
						</div>
						<div class="col pb-3">
							<button 
								class="btn-main" 
								type="button" 
								data-bs-toggle="modal" 
								data-bs-target="#modal-boss-simulation-date"
								data-more-boss-id=""
								data-more-boss-index-server="">Симуляция</button>
						</div>
					</div>
				</div>
				
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-boss-rewrite" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" >
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<form class="modal-content js-form-boss-rewrite" action="{{ route('dashboard.timer.item.rewrite') }}">
				@csrf
				@method('post')
				<input name="timerId" type="hidden" value="{{ $timerInfo->id }}">
				<input name="bossId" type="hidden" value="">
				<input name="indexServer" type="hidden" value="">

				<div class="modal-header">
					<h1 class="modal-title fs-5">Обновить время</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="form-group mb-3">
						<label for="formBossRewriteDateDead">Дата и время смерти:</label>
						<input name="dateDead" type="datetime-local" class="form-input" id="formBossRewriteDateDead" value="">
					</div>
					<div class="form-group">
						<label for="formBossRewriteDateResp">Дата и время респа:</label>
						<input name="dateResp" type="datetime-local" class="form-input" id="formBossRewriteDateResp" value="">
					</div>
					<div class="pt-3">
						<button type="submit" class="btn-main btn-main-lg">Обновить время</button>
					</div>
				</div>
			</form>
		</div>
	</div>


	<div class="modal fade" id="modal-boss-histories" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="staticBackdropLabel">История изменений</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<ul class="modal-histories-list"></ul>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-boss-simulation-date" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" >
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="staticBackdropLabel">Симуляция респов</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form class="modal-body js-form-boss-rewrite" action="{{ route('dashboard.timer.item.rewrite') }}">
					@csrf
					@method('post')
					<input name="timerId" type="hidden" value="{{ $timerInfo->id }}">
					<input name="dateResp" type="hidden" value="">
					<p>* Симуляция респавнов - это попытка спрогнозировать время, когда будет респавн.</p>
					<div class="js-modal-boss-simulation-date-content">

					</div>
				</form>
			</div>
		</div>
	</div>

	<script>
		globalAppData.timerItems = {!! json_encode($timerEntities) !!}
		globalAppData.timer = {!! json_encode($timerInfo) !!}
		// console.log(globalAppData);
	</script>

	
@endsection

@pushOnce('scripts')
	<script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/utc.js"></script>
    <script type="module">
		dayjs.extend(window.dayjs_plugin_utc)

		// let serverDate = "2025-11-21 22:00:00";
		// let currentDate = dayjs();
		// var dateMoreDateLast = dayjs(serverDate);

		// console.log(serverDate);
		// console.log(dateMoreDateLast.utc(true).local().format('YYYY.MM.DD HH:mm:ss'));
		// console.log(currentDate.utc().local().format('YYYY.MM.DD HH:mm:ss'));

		if( "id" in globalAppData.timer ) {
			// console.log("globalAppData.timer.id ", globalAppData.timer.id);
			window.Echo.private(`timer.${globalAppData.timer.id}`).listen('SendTimerNotification', (e) => {
				// console.log("event timer ", e.data.datetime);
				window.timerNotificationManager.addNotification("Изменения", e.message);
				window.timerManager.updateData(e.data);
			})
		}

		window.timerManager = {
			updateData: function(data) {
				const bossId = data.bossId;
				const bossIndexServer = data.indexServer;

				// обновляем globalAppData с элементом таймера
				for(let i = 0; i < globalAppData.timerItems.length; i++) {
					if(globalAppData.timerItems[i].bossId == bossId && globalAppData.timerItems[i].indexServer == bossIndexServer) {
						if("clear" in data) {
							globalAppData.timerItems[i].datetime = null;
						} else {
							globalAppData.timerItems[i].datetime = data.datetime;
						}
						
						// globalAppData.timerItems[i].histories = data.histories;
						globalAppData.timerItems[i].histories.unshift(data.lastHistoryElement);
					}
				}
				
				// start обновляем визуал элемента таймера
				if(bossId && bossIndexServer) {
					const container = document.querySelector(".js-container-boss[data-boss-id='"+ bossId +"'][data-index-server='"+ bossIndexServer +"']");
					container.style.order = data.order ? data.order : "9999999999999999";

					const timer = container.querySelector(".js-timer");
					const clsTimer = timer.classList;
					const newTimerElement = document.createElement("div");
					newTimerElement.className = clsTimer;

					if("clear" in data) {
						container.classList.remove("component-table__row_paused");
						container.classList.remove("component-table__row_selected");

						newTimerElement.dataset.date = "";
						newTimerElement.dataset.active = "";
					} else {
						container.classList.add("component-table__row_selected");
						container.classList.remove("component-table__row_paused");

						newTimerElement.dataset.date = data.datetime;
						newTimerElement.dataset.active = 1;
					}


					timer.replaceWith(newTimerElement);

					// start init таймера внутри элемента
					if( newTimerElement ) {
						// const endTime = new Date(newTimerElement.dataset.date);
						const endTime = dayjs(newTimerElement.dataset.date);
						const timeStr = newTimerElement.dataset.date;
						const isActive = newTimerElement.dataset.active;
						const that = this;
						
						if(timeStr != 0) {

							// const localEndTime = this.convertUtcToLocalDate(endTime);
							const localEndTime = endTime.utc(true).local();
							
							const timeinterval = setInterval(function(){
								const time = that.getTimeRemaining(localEndTime);

								// Удаляем интервал
								// если время вышло
								if(!time.isActive || !isActive){  
									clearInterval(timeinterval);
									that.offTimer(newTimerElement, true);
								} else {
									newTimerElement.innerHTML = time.hours + ":" + time.minutes + ":" + time.seconds;
								}

							},1000);

							const blockText = newTimerElement.closest(".js-container-boss").querySelector(".js-timer-text");
							const blockTimer = this.convertUtcToLocalDate(endTime);
							const blockTimerHours = blockTimer.hour() < 10 ? ("0" + blockTimer.hour()) : blockTimer.hour();
							const blockTimerMinutes = blockTimer.minute() < 10 ? ("0" + blockTimer.minute()) : blockTimer.minute();
							const blockTimerSeconds = blockTimer.second() < 10 ? ("0" + blockTimer.second()) : blockTimer.second();
							blockText.innerHTML = blockTimerHours + ":" + blockTimerMinutes + ":" + blockTimerSeconds;
							
						} else {
							this.offTimer(newTimerElement, false);

							const blockTextClear = newTimerElement.closest(".js-container-boss").querySelector(".js-timer-text");
							blockTextClear.innerHTML = "00:00:00";
						}
					}
					// end init таймера внутри элемента
				}
				// end обновляем визуал элемента таймера
			},
			offTimer: function (item, isPaused = false) {
				// чистим таймер
				item.innerHTML = "00:00:00";
				
				const wrapper = item.closest(".js-container-boss");
				if(wrapper) {
					// Убираем активный класс
					wrapper.classList.remove("component-table__row_selected");
					if(isPaused) {
						wrapper.classList.add("component-table__row_paused");
					}
				}
			},
			convertUtcToLocalDate: function (date) {
				return date.utc(true).local();
			},
			getTimeRemaining: function (endtime){
				const now = dayjs();
				const target = dayjs(endtime);
				let isActive = true;

				if (target.isBefore(now)) {
					return {  
						'hours': "00",  
						'minutes': "00",  
						'seconds': "00",
						'isActive': false
					};
				}

				const diff = target.diff(now, 'second');
				if(diff <= 0) {
					isActive = false;
				}
				let hours = Math.floor(diff / 3600);
				let minutes = Math.floor((diff % 3600) / 60);
				let seconds = diff % 60;
				if(hours < 10) {
					hours = "0" + hours;
				}
				if(minutes < 10) {
					minutes = "0" + minutes;
				}
				if(seconds < 10) {
					seconds = "0" + seconds;
				}

				return {  
					'hours': hours,  
					'minutes': minutes,  
					'seconds': seconds,
					'isActive': isActive
				};
			}
		};

	</script>
@endPushOnce