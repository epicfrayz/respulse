<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class TimerHistoryService {
    const COUNT_LAST_HISTORY = 10;

    public function getLastHistoryEntity($timerId, $entityId, $indexServer) {
        // TimerHistory::where("timer_id", $id)->take(self::COUNT_LAST_HISTORY)->get();
        return DB::table('timer_histories')
            ->where("timer_histories.timer_id", $timerId)
            ->where("timer_histories.entity_id", $entityId)
            ->where("timer_histories.index_server", $indexServer)
            ->orderBy('timer_histories.id', 'DESC')
            ->leftJoin('users', 'timer_histories.user_id', '=', 'users.id')
            ->orderBy('timer_histories.created_at', 'DESC')
            ->select(
                "timer_histories.id as id", 
                "timer_histories.old_data as old_data", 
                "timer_histories.new_data as new_data",
                "timer_histories.created_at as created_at",
                "users.name as userName")
            ->first();
    }

    public function getHistoryEntity($timerId, $entityId, $indexServer) {
        return DB::table('timer_histories')
            ->where("timer_histories.timer_id", $timerId)
            ->where("timer_histories.entity_id", $entityId)
            ->where("timer_histories.index_server", $indexServer)
            ->take(self::COUNT_LAST_HISTORY)
            ->leftJoin('users', 'timer_histories.user_id', '=', 'users.id')
            ->orderBy('timer_histories.created_at', 'DESC')
            ->select(
                "timer_histories.id as id", 
                "timer_histories.old_data as old_data", 
                "timer_histories.new_data as new_data",
                "timer_histories.created_at as created_at",
                "users.name as userName")
            ->get();
    }
}