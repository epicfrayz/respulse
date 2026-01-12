<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invite extends Model
{
    //
    protected $fillable = [
        'code',
        'create_user_id',
        'timer_id',
        'email',
        'is_active',
    ];
}
