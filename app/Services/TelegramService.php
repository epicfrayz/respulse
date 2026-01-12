<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\TelegramUser;

class TelegramService {
    protected string $token;
    protected string $apiUrl;

    public function __construct() {
        $this->token = env('TELEGRAM_BOT_TOKEN');
        $this->apiUrl = 'https://api.telegram.org/bot' . $this->token . '/';
    }

    public function sendMessage(int $chatId, string $text, array $params = []) {
        $defaultParams = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ];

        $params = array_merge($defaultParams, $params);

        return $this->request('sendMessage', $params);
    }

    public function setWebhook(string $url) {
        return $this->request('setWebhook', ['url' => $url]);
    }

    public function deleteWebhook() {
        return $this->request('deleteWebhook');
    }

    public function getWebhookInfo() {
        return $this->request('getWebhookInfo');
    }

    protected function request(string $method, array $params = []) {
        $url = $this->apiUrl . $method;
        
        try {
            $response = Http::post($url, $params);
            return $response->json();
        } catch (\Exception $e) {
            Log::error('Telegram API error: ' . $e->getMessage());
            return false;
        }
    }

    public function handleWebhook(array $data) {
        $message = $data['message'] ?? null;
        $resultMessage = "";
        
        if (!$message) {
            return;
        }

        $telegramChatId = $message['chat']['id'];
        $telegramUserName = $message['chat']['username'];
        $telegramMessageText = $message['text'] ?? '';

        // Вход в бота
        if ($telegramMessageText === '/start') {
            $resultMessage = "Добро пожаловать!";

            $telegramUserInSite = TelegramUser::where("chat_id", "=", $telegramChatId)->first();
            if( !$telegramUserInSite ) {
                $telegramUser = TelegramUser::create([
                    'username' => $telegramUserName,
                    'chat_id' => $telegramChatId,
                    'code' => ($telegramChatId . '_' . bin2hex(openssl_random_pseudo_bytes(16)))
                ]);
                $resultMessage .= " Ваш код: " . $telegramUser->code . ". Его необходимо ввести в настройках профиля на сайте.";
            } else {
                $resultMessage .= " Ваш код: " . $telegramUserInSite->code . ". Его необходимо ввести в настройках профиля на сайте.";
            }

            return $this->sendMessage($telegramChatId, $resultMessage);
        }

        // Получить код для авторзации
        if ($telegramMessageText === '/code') {
            $telegramUserInSite = TelegramUser::where("chat_id", "=", $telegramChatId)->first();

            // Если пользователя нет
            if( !$telegramUserInSite ) {
                $telegramUser = TelegramUser::create([
                    'username' => $telegramUserName,
                    'chat_id' => $telegramChatId,
                    'code' => ($telegramChatId . '_' . bin2hex(openssl_random_pseudo_bytes(16)))
                ]);
                $resultMessage = "Ваш код: " . $telegramUser->code . ". Его необходимо ввести в настройках профиля на сайте.";
            } 
            // Обновляем код пользователя
            else {
                $telegramUserInSite->code = ($telegramChatId . '_' . bin2hex(openssl_random_pseudo_bytes(16)));
                $telegramUserInSite->save();

                $resultMessage = "Ваш код: " . $telegramUserInSite->code . ". Его необходимо ввести в настройках профиля на сайте.";
            }
            
            return $this->sendMessage($telegramChatId, $resultMessage);
        }

        // Ответ на любое сообщение
        return $this->sendMessage($telegramChatId, "Неизвестная команда: $telegramMessageText");
    }

    /**
     * Отправка уведомления в телеграм бот о респе босса
     */
    public function sendNotification($telegramChatId, $resultMessage) {
        return $this->sendMessage($telegramChatId, $resultMessage);
    }
}