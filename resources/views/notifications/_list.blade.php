@forelse ($notifications as $notification)
    <div class="room-row align-items-start">
        <span class="unread {{ $notification->read_at ? 'invisible' : '' }}" style="min-width: .6rem; height: .6rem; padding: 0; margin-top: .45rem" aria-hidden="true"></span>
        <div>
            <div class="{{ $notification->read_at ? '' : 'fw-semibold' }}">{{ $notification->data['text'] }}</div>
            <small class="text-secondary">{{ $notification->created_at->format('d.m.Y H:i') }}</small>
            @if ($openRoomIds->contains($notification->data['room_id']))
                <a class="small ms-2" href="{{ route('rooms.show', $notification->data['room_id']) }}">Otağı aç</a>
            @endif
        </div>
    </div>
@empty
    <p class="text-secondary p-3 mb-0">Hələ bildiriş yoxdur.</p>
@endforelse