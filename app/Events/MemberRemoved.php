<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

// Üzv otaqdan çıxdı və ya çıxarıldı
class MemberRemoved implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public int $roomId, public int $userId)
    {
    }

    public function broadcastOn(): PresenceChannel
    {
        return new PresenceChannel("room.{$this->roomId}"); // nöqtədən sonra boşluq olmasın
    }

    public function broadcastWith(): array
    {
        return ['id' => $this->userId];
    }
}