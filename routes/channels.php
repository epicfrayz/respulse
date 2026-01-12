<?php

use App\Models\User;
use App\Models\UserTimer;
use Illuminate\Support\Facades\Broadcast;

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });

Broadcast::channel('timer.{id}', function (User $user, $id) {
    return UserTimer::hasAccessTimer($id);
});
