<?php

namespace App\Http\Controllers;

use App\Events\MemberRemoved;
use App\Events\RoomActivity;
use App\Http\Requests\AddMemberRequest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class RoomMemberController extends Controller
{
    public function store(AddMemberRequest $request, Room $room): RedirectResponse
    {
        $member = User::where('email', $request->validated('email'))->firstOrFail();

        $room->addMember($member);
        $this->push(new RoomActivity($room->id,[$member->id]));

        return back()->with('success', "{$member->name} otağa əlavə olundu.");
    }

    public function destroy(Room $room, User $user): RedirectResponse
    {
        $this->authorize('kick', [$room, $user]);

        $room->users()->detach($user->id);

        $this->push(new MemberRemoved($room->id, $user->id));
        $this->push(new RoomActivity($room->id, [$user->id]));

        return back()->with('success', "{$user->name} otaqdan çıxarıldı.");
    }
}