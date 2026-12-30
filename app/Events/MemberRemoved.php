<?php

namespace App\Events;


use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Override;

class MemberRemoved implements ShouldBroadcastNow{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public int $roomId, public int $userId){

    }

    #[Override]
    public function broadcastOn():array
    {
        return [new PresenceChannel("room.{$this->roomId}")];
    }
    public function broadcastWith():array{
        return ['id'=>$this->userId];
    }
  
}