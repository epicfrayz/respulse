<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimerController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\TelegramController;
use Illuminate\Support\Facades\Broadcast;


Auth::routes();
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect(route("dashboard.index"));
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::get('/email/verify', function () {
    return view('auth.verify');
})->middleware('auth')->name('verification.notice');

Route::post('/email/verification-notification', function (Request $request) {
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.resend');


Route::get('/', function() {
    return view('home');
})->name('home');

// Входная точка в дашборд
Route::group(["namespace" => "Dashboard", "prefix" => "dashboard", "middleware" => ["auth", "verified"]], function() {

    Route::get("/", function() {
        return view('dashboard');
    })->name("dashboard.index");

    Route::group(["namespace" => "News", "prefix" => "news"], function() {
        Route::get("/", [NewsController::class, "index"])->name("dashboard.news.index");
        Route::get("show/{id}", [NewsController::class, "show"])->name("dashboard.news.show");
    });

    Route::group(["namespace" => "Timer", "prefix" => "timer"], function() {
        Route::get("/", [TimerController::class, "index"])->name("dashboard.timer.index");
        Route::get("add", [TimerController::class, "create"])->name("dashboard.timer.create");//->middleware('can:add guild');
        Route::post('store', [TimerController::class, 'store'])->name('dashboard.timer.store');//->middleware('can:add guild');
        Route::get("show/{id}", [TimerController::class, "show"])->name("dashboard.timer.show")->middleware('timer.access');
        Route::get('edit/{timer}', [TimerController::class, 'edit'])->name('dashboard.timer.edit');//->middleware('can:edit posts');
        Route::put('update/{timer}', [TimerController::class, 'update'])->name('dashboard.timer.update');//->middleware('can:edit posts');

        Route::post('invite', [TimerController::class, 'invite'])->name('dashboard.timer.invite');
        Route::post('invite/add', [TimerController::class, 'inviteAdd'])->name('dashboard.timer.invite.add');

        Route::post('item/add', [TimerController::class, 'addTimerItem'])->name('dashboard.timer.item.add')->middleware('timer.access');
        Route::post('item/clear', [TimerController::class, 'clearTimerItem'])->name('dashboard.timer.item.clear')->middleware('timer.access');
        Route::post('item/rewrite', [TimerController::class, 'rewriteTimerItem'])->name('dashboard.timer.item.rewrite')->middleware('timer.access');
    });


})->middleware(['auth']);

Route::group(["namespace" => "Profile", "prefix" => "profile", "middleware" => ["auth", "verified"]], function() {
    Route::get('edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('update', [UserController::class, 'update'])->name('profile.update');
});

// Для админов
Route::group(["namespace" => "Admin", "prefix" => "admin", "middleware" => ["auth", "verified", "role:admin"]], function() {

    Route::get("/", [ManagerDashboardController::class, "index"])->name("admin.index");

    Route::group(["namespace" => "Import", "prefix" => "import"], function() {

        Route::get("addBoss", [ManagerDashboardController::class, "importAdd"])->name("admin.import.boss.add");
        Route::post('storeBoss', [ManagerDashboardController::class, 'importStore'])->name('admin.import.boss.store');

        Route::get("getDownload", [ManagerDashboardController::class, "getDownload"])->name("admin.import.boss.getDownload");
        Route::get('download-xlsx', [ManagerDashboardController::class, 'downloadFile'])->name("admin.import.boss.download");
        
    });

});

Route::group(["namespace" => "Telegram", "prefix" => "telegram"], function() {
    Route::post('webhook', [TelegramController::class, 'webhook']);
    Route::get('set-webhook', [TelegramController::class, 'setWebhook']);
    Route::get('test', [TelegramController::class, 'testMessage']);
});


Broadcast::routes();

Route::get('/sitemap.xml', function () {
    $pages = [
        '/' => ['priority' => 1.0, 'changefreq' => 'weekly']
    ];
    
    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"/>');
    
    foreach ($pages as $url => $data) {
        $item = $xml->addChild('url');
        $item->addChild('loc', config('app.url') . $url);
        $item->addChild('lastmod', now()->format('Y-m-d'));
        $item->addChild('changefreq', $data['changefreq']);
        $item->addChild('priority', $data['priority']);
    }
    
    return response($xml->asXML(), 200)
        ->header('Content-Type', 'text/xml');
});