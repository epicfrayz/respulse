<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Timer;
use App\Models\UserTimer;

class CheckTimerAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $timerId = $request->route('id');
        if( !$timerId ) {
            $timerId = $request->timerId;
        }
        $timer = Timer::findOrFail($timerId);
        
        $user = auth()->user();
        
        $isOwner = $timer->user_id === $user->id;
        $isInvited = $timer->invitedUsers()->where('user_id', $user->id)->exists();
        
        if (!$isOwner && !$isInvited) {
            abort(403, 'У вас нет доступа к этому таймеру');
        }
    
        return $next($request);
    }
}
