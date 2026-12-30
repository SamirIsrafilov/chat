<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

abstract class Controller
{
    use AuthorizesRequests;

    protected function push(ShouldBroadcast $event):void{
        rescue(function () use ($event) {
            broadcast($event)->toOthers();
        });
    }
}
