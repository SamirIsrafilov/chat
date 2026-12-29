<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\RoomType;
use App\Http\Requests\RoomRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;



class RoomController extends Controller
{
    
public function index(Request $request): View{
    $user= $request->user();

    return view('rooms.index', [
        'myRooms'=>Room::forUser($user)
        ->where('type', '!=', RoomType::Direct->value)
        ->withCount('users')->orderBy('name')->get(),


        'openRooms'=>Room::where('type', RoomType::Public->value)
        ->whereDoesntHave('users', fn($q)=>$q->whereKey($user->id))
        ->withCount('users')->orderBy('name')->get(),
    ]);
}


public function store(RoomRequest $request): RedirectResponse{
    $user =$request->user();

    $room=DB::transaction(function () use ($request, $user){
        $room=new Room(['name'=>$request->validated('name')]);
        $room->owner_id=$user->id;
        $room->type=RoomType::from($request->validated('type'));
        $room->save();

        $room->users()->attach($user->id);

        return $room;
    });
    return redirect()->route('rooms.show', $room)->with('success', 'Otaq yaradildi.');
}

public function show(Room $room):View{
    $this->authorize('view', $room);

    return view('rooms.show',[
        'room'=>$room->load('owner'),
        'members'=>$room->users()->orderBy('name')->get(['users.id', 'users.name']),
    ]);
}


public function update(RoomRequest $request, Room $room):RedirectResponse{
    $room->update(['name'=>$request->validate('name')]);

    return back()->with('success', 'Otagin adi deyisdirildi.');
}

public function destroy(Room $room): RedirectResponse{
    $this->authorize('manage',$room);

    $room->delete();
    return redirect()->route('rooms.index')->with('success','Otaq silindi.');
}

public function join(Request $request, Room $room):RedirectResponse{
$this->authorize('join', $room);

$room->users()->syncWithoutDetaching([$request->user()->id]);

return redirect()->route('rooms.show', $room)->with('success', 'Otaga qosuldunuz.');
}

public function leave(Request $request, Room $room): RedirectResponse{
    $this->authorize('leave', $room);

    $room->users()->detach($request->user()->id);

    return redirect()->route('rooms.index')->with('success', 'Otagi terk etdiniz.');
}
}
