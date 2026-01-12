<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\TimerItem;
use App\Observers\TimerItemObserver;
use Illuminate\Support\Facades\Queue;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CurrentUserProvider
{
    
    public function getId(): string
    {
        return (string) Auth::id();
    }

    public function getUser()
    {
        return Auth::user();
    }

    public function check()
    {
        return Auth::check();
    }
}
