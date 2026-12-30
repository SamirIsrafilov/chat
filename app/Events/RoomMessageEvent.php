<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Override;

abstract class RoomMessageEvent implements ShouldBroadcastNow
{

    use Dispatchable, InteractsWithSockets;

    public function __construct(public int $roomId, public int $messageId) {}



    public function broadcastOn(): array
    {
        return [new PrivateChannel("room. {$this->roomId}")];
    }


    public function broadcastWith(): array
    {
        return ['id' => $this->messageId];
    }
}
