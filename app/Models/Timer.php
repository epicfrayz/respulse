<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Timer extends Model
{
    //
    protected $fillable = ['name','user_id', 'game_id', 'count_servers_game'];

    public function invitedUsers() {
        return $this->belongsToMany(User::class, 'user_timers', 'timer_id', 'user_id');
    }
}
