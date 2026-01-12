<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class UserService {

    public function getUsersByTimer($timer) {
        $users = DB::table('users')
            ->join('user_timers', 'user_timers.user_id', '=', 'users.id')
            ->where('user_timers.timer_id', "=", $timer->id)
            ->get();

        foreach ($users as $key => $value) {
            if($value->user_id == $timer->user_id) {
                $users[$key]->isOwner = true;
            } else {
                $users[$key]->isOwner = false;
            }
        }

        return $users;
    }

}