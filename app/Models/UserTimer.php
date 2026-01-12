<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UserTimer extends Model
{
    //
    protected $fillable = ['user_id','timer_id'];

    public static function hasAccessTimer($timerId)  {
        $userId = Auth::id();
        
        if (!$userId) {
            return false;
        }

        return self::where('user_id', $userId)
            ->where('timer_id', $timerId)
            ->exists();
    }
}
