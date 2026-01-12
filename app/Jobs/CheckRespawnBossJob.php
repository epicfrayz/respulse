<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Timer;
use App\Models\TimerItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Services\TelegramService;
use Illuminate\Support\Facades\DB;
use App\Models\NotificationRespawn;

class CheckRespawnBossJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $notificationRespawn = NotificationRespawn::where('state', true)->get();

        $dateNotification = Carbon::now();
        $dateNotification->subSeconds(60);

        $telegramBot = new TelegramService();

        foreach($notificationRespawn as $index => $notification) {

            if ( $notification->datetime <= $dateNotification ) {
                $users = DB::table('user_timers')
                    ->where("user_timers.timer_id", "=", $notification->timer_id)
                    ->join('users', 'users.id', '=', 'user_timers.user_id')
                    ->leftJoin('telegram_users', 'telegram_users.user_id', '=', 'users.id')
                    ->select('users.id as userId', 'users.name as userName', 'users.email as userEmail', 'telegram_users.active as telegramUserActive', 'telegram_users.chat_id as telegramUserChatId')
                    ->get();

                foreach($users as $user) {
                    if($user->telegramUserActive) {
                        $telegramBot->sendNotification($user->telegramUserChatId, $notification->text);
                    }
                }

                if($notification->is_last) {
                    $timerItem = TimerItem::where('id', $notification->timer_item_id)->first();
                    $timerItem->state = false;
                    $timerItem->save();
                }

                $notificationRespawn[$index]->delete();
            }
        }

    }
}
