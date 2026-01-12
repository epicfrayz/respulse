<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendTimerNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    public $message;
    public $timerId;
    public $data;

    public function __construct($timerId, $message, $data) {
        $this->timerId = $timerId;
        $this->message = $message;
        $this->data = $data;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('timer.'.$this->timerId),
            new Channel('public-test-channel'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'data' => $this->data,
            'time' => now()->toDateTimeString(),
        ];
    }
}
