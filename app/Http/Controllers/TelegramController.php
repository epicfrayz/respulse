<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    protected TelegramService $telegram;

    public function __construct(TelegramService $telegram) {
        $this->telegram = $telegram;
    }

    public function setWebhook() {
        return response()->json(
            $this->telegram->setWebhook(
                env('TELEGRAM_WEBHOOK_URL')
            )
        );
    }

    public function webhook(Request $request) {
        $data = $request->all();
        
        return $this->telegram->handleWebhook($data);
    }

    public function testMessage() {
        return $this->telegram->sendMessage(
            env('TELEGRAM_CHAT_ID'), 
            "Тестовое сообщение из Laravel"
        );
    }
}
