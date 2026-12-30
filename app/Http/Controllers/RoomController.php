<?php

namespace App\Http\Controllers;

use App\Enums\RoomType;
use App\Events\MemberRemoved;
use App\Http\Requests\ReadRequest;
use App\Http\Requests\RoomRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        [$rooms, $direct] = Room::listFor($user);

        return view('rooms.index', [
            'myRooms' => $rooms,
            'directRooms' => $direct,
            // üzv olmadığım açıq otaqlar
            'openRooms' => Room::where('type', RoomType::Public->value)
                ->whereDoesntHave('users', fn ($q) => $q->whereKey($user->id))
                ->withCount('users')->orderBy('name')->get(),
        ]);
    }

    // Sol panelin HTML-i: unread.js sayları bununla yeniləyir
    public function sidebar(Request $request): View
    {
        return view('rooms._sidebar', ['activeId' => $request->integer('active')]);
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        $user = $request->user();

        $room = DB::transaction(function () use ($request, $user) {
            $room = new Room(['name' => $request->validated('name')]);
            $room->owner_id = $user->id;                                   // $fillable-da deyil
            $room->type = RoomType::from($request->validated('type'));
            $room->save();
            $room->addMember($user);                                       // sahib avtomatik üzvdür

            return $room;
        });

        return redirect()->route('rooms.show', $room)->with('success', 'Otaq yaradıldı.');
    }

    public function show(Request $request, Room $room): View
    {
        $this->authorize('view', $room);

        $user = $request->user();
        $limit = 30;
        $beforeId = $request->integer('before');

        // limit+1 çəkirik: "köhnələr var" yoxlaması üçün
        $rows = $room->messages()
            ->with('user:id,name')
            ->when($beforeId, fn ($q) => $q->where('id', '<', $beforeId))
            ->orderByDesc('id')
            ->limit($limit + 1)
            ->get();

        return view('rooms.show', [
            'room' => $room->load('owner'),
            'title' => $room->titleFor($user),
            'members' => $room->users()->orderBy('name')->get(['users.id', 'users.name']),
            'messages' => $rows->take($limit)->reverse()->values(),
            'hasMore' => $rows->count() > $limit,
            'beforeId' => $beforeId,
            // silmə düyməsini göstərmək üçün (əsl yoxlama policy-dədir)
            'isOwner' => ! $room->isDirect() && $room->owner_id === $user->id,
        ]);
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $room->update(['name' => $request->validated('name')]);

        return back()->with('success', 'Otağın adı dəyişdirildi.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->authorize('manage', $room);

        $room->delete(); // üzvlük və mesajlar cascade ilə silinir

        return redirect()->route('rooms.index')->with('success', 'Otaq silindi.');
    }

    public function join(Request $request, Room $room): RedirectResponse
    {
        $this->authorize('join', $room);

        $room->addMember($request->user());

        return redirect()->route('rooms.show', $room)->with('success', 'Otağa qoşuldunuz.');
    }

    public function leave(Request $request, Room $room): RedirectResponse
    {
        $this->authorize('leave', $room);

        $room->users()->detach($request->user()->id);

        $this->push(new MemberRemoved($room->id, $request->user()->id));

        return redirect()->route('rooms.index')->with('success', 'Otağı tərk etdiniz.');
    }

    // Bu mesaja qədər hamısı oxundu
    public function read(ReadRequest $request, Room $room): Response
    {
        // uydurma böyük ID gələcək mesajları da "oxunmuş" etməsin
        $lastId = $room->messages()->withTrashed()
            ->where('id', '<=', $request->validated('message_id'))
            ->max('id');

        if ($lastId) {
            $room->markRead($request->user(), $lastId);
        }

        return response()->noContent();
    }
}