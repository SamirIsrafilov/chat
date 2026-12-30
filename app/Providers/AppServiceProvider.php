<?php

namespace App\Providers;

use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('rooms._sidebar', function ($view) {
            [$rooms, $direct] = Room::listFor(Auth::user(), $view->getData()['activeId']);

            $view->with(['sidebarRooms' => $rooms, 'sidebarDirect' => $direct]);
        });
    }
}