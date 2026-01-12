<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimerEntity extends Model
{
    //
    protected $fillable = [
        'name',
        'game_id',
        'type',
        'location',
        'respawn',
        'respawn_text',
        'image'
    ];
}
