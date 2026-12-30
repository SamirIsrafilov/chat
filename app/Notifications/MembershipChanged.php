<?php

namespace App\Notifications;


use App\Models\Room;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;




class MembershipChanged extends Notification{
    use Queueable;


    public function __construct(
private Room $room,
private User $actor,
private bool $added,
    )
    {
      
    }


    public function via(object $notifiable):array{
        return ['database', 'broadcast'];
    }


    public function toArray(object $notifiable):array{
        return[
            'room_id'=>$this->room->id,
            'text'=>$this->added
            ? "{$this->actor->name} sizi # {$this->room->name} otagina elave etdi."
            : "{$this->actor->name} sizi # {$this->room->name} otagindan cixirdi.",
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage{
        return (new BroadcastMessage($this->toArray($notifiable)))->onConnection('sync');
    }
}