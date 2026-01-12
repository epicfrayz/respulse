<?php
namespace App\Services;

use App\Models\TimerEntity;
use App\Models\Timer;
use Carbon\Carbon;
use App\Models\TimerItem;
use App\Events\SendTimerNotification;
use App\Services\TimerHistoryService;
use App\Services\NotificationService;

class TimerItemService {

    public function __construct(
        private TimerHistoryService $timerHistoryService, 
        private NotificationService $notificationService
    ) {

    }

    public function add($data)
    {
        $boss = TimerEntity::where('id', $data['bossId'])->first();

        $bossRespawnSeconds = Carbon::parse('00:00:00')->diffInSeconds( Carbon::parse($boss->respawn) );

        $dateRespawnBoss = Carbon::now();
        $dateRespawnBoss->addSeconds( $bossRespawnSeconds );

        $timer = Timer::findOrFail($data['timerId']);

        $timerItem = TimerItem::where('timer_id', $data['timerId'])
            ->where('entityId', $data['bossId'])
            ->where('index_server', $data['indexServer'])
            ->first();

        if($timerItem) {
            $timerItem->state = true;
            $timerItem->respawn = $dateRespawnBoss;
            $timerItem->save();
        } 
        // Создаем новый элемент в таймере
        else {
            $timerItem = TimerItem::create([
                'timer_id' => $data['timerId'],
                'name' => $boss->name,
                'entityId' => $boss->id,
                'index_server' => $data['indexServer'],
                'state' => 1,
                'respawn' => $dateRespawnBoss,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        // Добавляем уведомления
        $textNotification = ($boss->name . "(" . $data["indexServer"] . ")");
        $this->notificationService->remove($timer->id, $timerItem->id);
        $this->notificationService->add($timer->name, $timer->id, $timerItem->id, $dateRespawnBoss, $textNotification);

        $eventMessage = "Обновили данные у $boss->name ($timerItem->index_server)";
        $eventData = [
            'bossId' => $boss->id,
            'indexServer' => $timerItem->index_server,
            'datetime' => $dateRespawnBoss->toDateTimeString(),
            'lastHistoryElement' => $this->timerHistoryService->getLastHistoryEntity($timer->id, $boss->id, $timerItem->index_server),
            'order' => $dateRespawnBoss->getTimestamp()
        ];

        event(new SendTimerNotification($timer->id, $eventMessage, $eventData));

        return [
            'bossId' => $boss->id, 
            'dateRespawnBoss' => $dateRespawnBoss->toDateTimeString(), 
            'order' => $dateRespawnBoss->getTimestamp()
        ];
    }

    public function remove($data) {
        $boss = TimerEntity::where('id', $data['bossId'])->first();
        $timer = Timer::findOrFail($data['timerId']);

        $timerItem = TimerItem::where('timer_id', $timer->id)
            ->where('entityId', $data['bossId'])
            ->where('index_server', $data['indexServer'])
            ->first();

        if($timerItem) {
            $this->notificationService->remove($timer->id, $timerItem->id);
            
            $timerItem->delete();

            $eventMessage = "Обновили данные у $boss->name ($timerItem->index_server)";
            $eventData = [
                'bossId' => $boss->id,
                'indexServer' => $timerItem->index_server,
                'lastHistoryElement' => $this->timerHistoryService->getLastHistoryEntity($timer->id, $boss->id, $timerItem->index_server),
                'clear' => 1
            ];

            event(new SendTimerNotification($timer->id, $eventMessage, $eventData));
        }

        return [
            'bossId' => $boss->id, 
            'dateRespawnBoss' => 0, 
            'order' => 0
        ];
    }

    public function edit($data) {
        $boss = TimerEntity::where('id', $data['bossId'])->first();
        $bossRespawnSeconds = Carbon::parse('00:00:00')->diffInSeconds( Carbon::parse($boss->respawn) );

        // Время респа в приоритете
        if(isset($data['utcDateResp']) && $data['utcDateResp']) {
            $dateRespawnBoss = Carbon::parse($data['utcDateResp']);
        } else {
            // Дата смерти в utc-0
            $dateRespawnBoss = Carbon::parse($data['utcDateDead']);
            $dateRespawnBoss->addSeconds( $bossRespawnSeconds );
        }

        // Защита от дурака
        // Если время респа уже прошло
        if( $dateRespawnBoss < Carbon::now()->addMinutes(2) ) {
            return response()->json([
                'bossId' => $boss->id, 
                'dateRespawnBoss' => $dateRespawnBoss->toDateTimeString(), 
                'order' => $dateRespawnBoss->getTimestamp(),
                'message' => 'Респ уже прошел'
            ]);
        }

        $timerItem = TimerItem::where('timer_id', $data['timerId'])
            ->where('entityId', $data['bossId'])
            ->where('index_server', $data['indexServer'])
            ->first();

        if($timerItem) {
            $timerItem->state = true;
            $timerItem->respawn = $dateRespawnBoss;
            $timerItem->save();
        } 
        // Создаем новый элемент в таймере
        else {
            $timerItem = TimerItem::create([
                'timer_id' => $data['timerId'],
                'name' => $boss->name,
                'entityId' => $boss->id,
                'index_server' => $data['indexServer'],
                'state' => 1,
                'respawn' => $dateRespawnBoss,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
        
        $timer = Timer::findOrFail($data['timerId']);
        
        $textNotification = ($boss->name . "(" . $data["indexServer"] . ")");
        $this->notificationService->remove($data['timerId'], $timerItem->id);
        $this->notificationService->add($timer->name, $timer->id, $timerItem->id, $dateRespawnBoss, $textNotification);

        $eventMessage = "Обновили данные у $boss->name ($timerItem->index_server)";
        $eventData = [
            "bossId" => $boss->id,
            "indexServer" => $timerItem->index_server,
            "datetime" => $dateRespawnBoss->toDateTimeString(),
            "lastHistoryElement" => $this->timerHistoryService->getLastHistoryEntity($timer->id, $boss->id, $timerItem->index_server),
            'order' => $dateRespawnBoss->getTimestamp()
        ];

        event(new SendTimerNotification($data['timerId'], $eventMessage, $eventData));

        return [
            'bossId' => $boss->id, 
            'dateRespawnBoss' => $dateRespawnBoss->toDateTimeString(), 
            'order' => $dateRespawnBoss->getTimestamp()
        ];
    }

}