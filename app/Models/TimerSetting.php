<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimerSetting extends Model
{
    //
    protected $fillable = [
        'timer_id',
        'entity_id',
        'index_server'
    ];
}
