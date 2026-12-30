<?php

namespace App\Http\Controllers;

use App\Events\MemberRemoved;
use App\Events\RoomActivity;
use App\Http\Requests\AddMemberRequest;
use App\Models\Room;
use App\Models\User;
use App\Notifications\MembershipChanged;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoomMemberController extends Controller
{
    public function store(AddMemberRequest $request, Room $room): RedirectResponse
    {
        $member = User::where('email', $request->validated('email'))->firstOrFail();

        if ($room->isMember($member)) {
            return back()->withErrors(['email' => "{$member->name} artıq bu otağın üzvüdür."]);
        }

        $room->addMember($member);

        $this->notifyMember($member, $room, $request->user(), added: true);
        $this->push(new RoomActivity($room->id, [$member->id])); // otaq onun panelində dərhal görünsün

        return back()->with('success', "{$member->name} otağa əlavə olundu.");
    }

    public function destroy(Request $request, Room $room, User $user): RedirectResponse
    {
        $this->authorize('kick', [$room, $user]);

        $room->users()->detach($user->id);

        $this->notifyMember($user, $room, $request->user(), added: false);
        $this->push(new MemberRemoved($room->id, $user->id));
        $this->push(new RoomActivity($room->id, [$user->id])); // otaq onun panelindən silinsin

        return back()->with('success', "{$user->name} otaqdan çıxarıldı.");
    }

    // Reverb sönülüdürsə, bildiriş bazada qalır, əməliyyat pozulmur
    private function notifyMember(User $member, Room $room, User $actor, bool $added): void
    {
        rescue(fn () => $member->notify(new MembershipChanged($room, $actor, $added)));
    }
}