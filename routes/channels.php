<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Room;
use App\Models\User;

Broadcast::channel('App.Models.User.{id}', function (User $user, int $id) {
    return  $user->id ===  $id;
});


Broadcast::channel('room.{room}', function (User $user, Room $room) {
    return $user->can('view', $room)
        ? ['id' => $user->id, 'name' => $user->name]
        : false;
});
