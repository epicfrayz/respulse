<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\TimerItem;
use App\Observers\TimerItemObserver;
use Illuminate\Support\Facades\Queue;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{

    protected $namespace = "App\\Http\\Controllers";
    
    public function register(): void
    {
    }

    public function boot(): void
    {
        \Illuminate\Auth\Middleware\Authenticate::redirectUsing(function ($request) {
            return route('home'); 
        });
        TimerItem::observe(TimerItemObserver::class);
    }
}
