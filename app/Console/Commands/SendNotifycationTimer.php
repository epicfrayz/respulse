<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendNotifycationTimer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifycation:timer';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::debug('An informational message.');
        // \Illuminate\Support\Facades\Http::post("https://api.telegram.org/:/sendMessage", [
        //     "chat_id" => "712531723",
        //     "text" => "hello"
        // ]);
    }
}
