<?php 

namespace App\Http\Controllers;


use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;


class NotificationController extends Controller{
    public function index(Request $request): View{
        $user=$request->user();
        $notifications=$user->notifications()->limit(20)->get();


        return view('notifications._list',[
            'notifications'=>$notifications,
            'openRoomIds'=>Room::forUser($user)
            ->whereIn('id', $notifications->pluck('data.room_id'))
            ->pluck('id'),
        ]);
    }


    public function read(Request $request):Response{
        $request->user()->unreadNotification()->update(['read_at'=>now()]);

        return response()->noContent();
    }
}