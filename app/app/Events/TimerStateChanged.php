<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TimerStateChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $action; // 'started', 'paused', 'resumed', 'stopped'

    public function __construct($action = null)
    {
        $this->action = $action;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('timer-channel'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'TimerStateChanged';
    }
}
