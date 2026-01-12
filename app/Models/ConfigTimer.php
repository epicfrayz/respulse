<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfigTimer extends Model
{
    //
    protected $fillable = [
        'timer_id',
        'count_servers_in_game'
    ];
}
