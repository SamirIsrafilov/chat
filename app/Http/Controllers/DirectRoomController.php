<?php
namespace App\Http\Controllers;


use App\Http\Requests\DirectRoomRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;


class DirectRoomController extends Controller{

public function store(DirectRoomRequest $request):RedirectResponse{
    $room=Room::directBetween($request->user(), $request->recipient);

    return redirect()->route('rooms.show', $room);
}
}