<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimerItem extends Model
{
    //
    protected $fillable = [
        'timer_id',
        'name',
        'entityId',
        'datetime',
        'index_server',
        'state',
        'respawn',
        'created_at',
        'updated_at'
    ];
}
