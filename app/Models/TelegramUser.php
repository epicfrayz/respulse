<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramUser extends Model
{
    //
    protected $fillable = [
        'user_id',
        'username',
        'code',
        'chat_id',
        'active',
        'state',
    ];
}
