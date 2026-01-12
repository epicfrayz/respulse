<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


// Route::prefix('v1')->group(function () {
//     Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);
// });

Route::prefix('v1')
->middleware(['auth:sanctum'])
->group(function () {
    Route::get('/user', [\App\Http\Controllers\Api\V1\AuthController::class, 'getUser']);
    // Route::get('/user', function (Request $request) {
    //     return $request->user();
    // });

    Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);

    Route::group(["namespace" => "Profile", "prefix" => "profile"], function() {
        // Route::get('edit', [\App\Http\Controllers\Api\V1\UserController::class, 'edit']);
        Route::put('storeEditTelegram', [\App\Http\Controllers\Api\V1\UserController::class, 'storeEditTelegram']);
    });

    Route::prefix('timers')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V1\TimerController::class, 'getTimers']);
        Route::post('/timerElements', [\App\Http\Controllers\Api\V1\TimerController::class, 'getTimerElements']);
        Route::get('{timerId}', [\App\Http\Controllers\Api\V1\TimerController::class, 'getTimerItems']);
        Route::post('store', [\App\Http\Controllers\Api\V1\TimerController::class, 'store']);
        Route::patch('updateTimer', [\App\Http\Controllers\Api\V1\TimerController::class, 'updateTimer']);
        Route::post('invite/add', [\App\Http\Controllers\Api\V1\TimerController::class, 'inviteAdd']);
    });

    Route::get('/games', [\App\Http\Controllers\Api\V1\TimerController::class, 'getGames']);
});

// Route::prefix('v1')->group(function () {
//     Route::prefix('test')->group(function () {
//         Route::prefix('timers')->group(function () {
//             Route::get('/', [\App\Http\Controllers\Api\V1\TimerController::class, 'getTimers']);
//             Route::get('{timerId}', [\App\Http\Controllers\Api\V1\TimerController::class, 'getTimerItems']);
//             Route::post('store', [\App\Http\Controllers\Api\V1\TimerController::class, 'store']);
//             Route::patch('updateTimer', [\App\Http\Controllers\Api\V1\TimerController::class, 'updateTimer']);
//         });
//         Route::get('/games', [\App\Http\Controllers\Api\V1\TimerController::class, 'getGames']);
//     });
// });