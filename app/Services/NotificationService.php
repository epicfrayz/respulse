<?php
namespace App\Services;

use App\Models\NotificationRespawn;
use Carbon\Carbon;

class NotificationService {

    public function add($timerName, $timerId, $timerItemId, $datetimeRespawnBoss, $textNotification) {
        $preMessageBot = "<b>Таймер " . $timerName . ".</b>\n";
        
        // за 5 мин
        $datetimeRespawnBoss5min = new Carbon($datetimeRespawnBoss);
        $datetimeRespawnBoss5min->subSeconds( 60 * 5 );
        NotificationRespawn::create([
            'timer_id' => $timerId,
            'timer_item_id' => $timerItemId,
            'datetime' => $datetimeRespawnBoss5min,
            'state' => true,
            'is_last' => false,
            'text' => ($preMessageBot . 'Менее 5 минут до респавна ' . $textNotification)
        ]);

        // за 1 мин
        $datetimeRespawnBoss1min = new Carbon($datetimeRespawnBoss);
        $datetimeRespawnBoss1min->subSeconds( 60 * 1 );
        NotificationRespawn::create([
            'timer_id' => $timerId,
            'timer_item_id' => $timerItemId,
            'datetime' => $datetimeRespawnBoss1min,
            'state' => true,
            'is_last' => true,
            'text' => ($preMessageBot . 'Менее 1 минуты до респавна ' . $textNotification)
        ]);
    }

    public function remove($timerId, $timerItemId) {
        NotificationRespawn::where('timer_id', $timerId)->where('timer_item_id', $timerItemId)->delete();
    }

}