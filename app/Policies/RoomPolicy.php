<?php

namespace App\Policies;

use App\Models\Room;
use App\Models\User;
use App\Enums\RoomType;
use Illuminate\Auth\Access\Response;

class RoomPolicy
{
  
  
    public function view(User $user, Room $room): bool
    {
        return $room->isMember($user);
    }

    public function join(User $user, Room $room):bool{
        return $room->type===RoomType::Public && ! $room->isMember($user);
    }

    public function leave(User $user, Room $room):bool{

    return ! $room->isDirect()
    && $room->owner_id !== $user->id
    && $room->isMember($user);
    }

    public function manage(User $user, Room $room):bool{
        return ! $room->isDirect() && $room->owner_id===$user->id;
    }

    public function kick(User $user, Room $room, User $target) : bool {
        return $this->manage($user, $room) && $target->id !== $room->owner_id;
    }
   

    public function send(User $user, Room $room): bool{
        return $room->isMember($user);
    }


}
