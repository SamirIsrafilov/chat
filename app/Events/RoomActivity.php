<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Override;

class RoomActivity implements ShouldBroadcastNow{

use Dispatchable, InteractsWithSockets;


public function __construct(public int $roomId, public array $userIds)
{
}


	public function broadcastOn():array
    {
       return array_map(fn (int $id)=>new PrivateChannel("App.Models.User.{$id}"), $this->userIds); 
    }


    public function broadcastWith(): array{
        return ['room_id'=> $this->roomId];
    }
}