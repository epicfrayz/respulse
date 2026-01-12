<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationRespawn extends Model
{
    //
    protected $fillable = [
        'timer_id',
        'timer_item_id',
        'datetime',
        'state',
        'text',
        'is_last'
    ];
}
