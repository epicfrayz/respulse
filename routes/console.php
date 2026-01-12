<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\ForgotUserEmailJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\CheckRespawnBossJob;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Schedule::call(function () {
//     (new CheckRespawnBossJob())->handle();
// })->hourly();
Schedule::call(function () {
    (new CheckRespawnBossJob())->handle();
})->everyMinute();
