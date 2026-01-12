<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Schedule as RRRR;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware
        ->validateCsrfTokens(except: [
            'telegram/*'
        ])
        ->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'timer.access' => \App\Http\Middleware\CheckTimerAccess::class,
        ])
        ->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //Spatie\Permission\PermissionServiceProvider::class,
    })
    ->withSchedule(function (Schedule $schedule) {
        // Log::debug('debug withSchedule');
        // $schedule->command("notifycation:timer")->everyMinute();
    })
    ->create();
