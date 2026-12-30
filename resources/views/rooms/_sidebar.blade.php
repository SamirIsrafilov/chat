<nav class="rail" aria-label="Otaqlar və söhbətlər"
     data-total="{{ $sidebarRooms->sum('unread_count') + $sidebarDirect->sum('unread_count') }}">
    <div class="rail-head">
        <span>Otaqlarım</span>
        <a href="{{ route('rooms.index') }}">Hamısı</a>
    </div>

    @foreach ($sidebarRooms as $r)
        <a href="{{ route('rooms.show', $r) }}" class="rail-link {{ $activeId === $r->id ? 'is-active' : '' }}"
           data-rail-room="{{ $r->id }}" data-unread="{{ $r->unread_count }}"
           @if ($activeId === $r->id) aria-current="page" @endif>
            <span class="text-truncate"># {{ $r->name }}</span>
            @if ($r->unread_count)
                <span class="unread" aria-label="{{ $r->unread_count }} oxunmamış">{{ $r->unread_count > 99 ? '99+' : $r->unread_count }}</span>
            @elseif ($r->type->value === 'private')
                <small>özəl</small>
            @endif
        </a>
    @endforeach

    <div class="rail-head"><span>Birbaşa söhbətlər</span></div>

    @forelse ($sidebarDirect as $r)
        <a href="{{ route('rooms.show', $r) }}" class="rail-link {{ $activeId === $r->id ? 'is-active' : '' }}"
           data-rail-room="{{ $r->id }}" data-unread="{{ $r->unread_count }}"
           @if ($activeId === $r->id) aria-current="page" @endif>
            <span class="rail-person">
                <span class="avatar avatar-sm" style="background: {{ $r->partnerFor(auth()->user())?->avatarColor() ?? 'gray' }}" aria-hidden="true">{{ mb_substr($r->titleFor(auth()->user()), 0, 1) }}</span>
                <span class="text-truncate">{{ $r->titleFor(auth()->user()) }}</span>
            </span>
            @if ($r->unread_count)
                <span class="unread" aria-label="{{ $r->unread_count }} oxunmamış">{{ $r->unread_count > 99 ? '99+' : $r->unread_count }}</span>
            @endif
        </a>
    @empty
        <small class="px-2" style="color: var(--rail-muted)">Hələ söhbət yoxdur</small>
    @endforelse
</nav>