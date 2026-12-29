<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddMemberRequest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\RedirectResponse;


class RoomMemberController extends Controller
{
    public function store(AddMemberRequest $request, Room $room):RedirectResponse{
        $member=User::where('email', $request->validated('email'))->firstOrFail();

        $room->users()->syncWithoutDetaching([$member->id]);


        return back()->with('success', "{$member->name} otaga elave olundu.");
    }

    public function destroy(Room $room, User $user):RedirectResponse{
        $this->authorize('kick', [$room, $user]);
        $room->users()->detach($user->id);

        return back()->with('success', "{$user->name} otaqdan cixarildi.");
    }
}
