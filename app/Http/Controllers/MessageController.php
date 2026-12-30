<?php

namespace App\Http\Controllers;

use App\Events\MessageDeleted;
use App\Events\MessageSent;
use App\Events\MessageUpdated;
use App\Events\RoomActivity;
use App\Http\Requests\MessageRequest;
use App\Models\Message;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function show(Request $request, Room $room, Message $message): View
    {
        $this->authorize('view', $room);

        return $this->partial($request, $room, $message);
    }

    public function store(MessageRequest $request, Room $room): View|RedirectResponse
    {
        $message = new Message(['body' => $request->validated('body')]);
        $message->room_id = $room->id;
        $message->user_id = $request->user()->id;
        $message->save();

        $this->push(new MessageSent($room->id, $message->id));
        $this->pushActivity($room, $message->user_id);

        return $request->ajax()
            ? $this->partial($request, $room, $message)
            : redirect()->route('rooms.show', $room);
    }

    public function update(MessageRequest $request, Room $room, Message $message): View|RedirectResponse
    {
        $message->body = $request->validated('body');
        $message->edited_at = now();
        $message->save();

        $this->push(new MessageUpdated($room->id, $message->id));

        return $request->ajax()
            ? $this->partial($request, $room, $message)
            : back();
    }

    public function destroy(Request $request, Room $room, Message $message): Response|RedirectResponse
    {
        $this->authorize('delete', $message);

        $message->delete();

        $this->push(new MessageDeleted($room->id, $message->id));
        $this->pushActivity($room, $request->user()->id);

        return $request->ajax() ? response()->noContent() : back();
    }


    private function pushActivity(Room $room, int $exceptUserId):void{
        $userIds=$room->users()->whereKeyNot($exceptUserId)->pluck('users.id')->all();

        $this->push(new RoomActivity($room->id, $userIds));
    }

    private function partial(Request $request, Room $room, Message $message): View
    {
        return view('rooms._message', [
            'message' => $message->load('user:id,name'),
            'room' => $room,
            'isOwner' => ! $room->isDirect() && $room->owner_id === $request->user()->id,
        ]);
    }
}