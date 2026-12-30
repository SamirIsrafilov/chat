@extends('layouts.app')

@section('title', $title)
@section('body-class', 'chat-page')
@section('main-class', 'chat-main')

@section('content')
@include('rooms._sidebar', ['activeId' => $room->id])

<section class="chat-pane">
    <div class="chat-head">
        <div class="text-truncate">
            <h1 class="text-truncate">{{ $room->isDirect() ? '' : '# ' }}{{ $title }}</h1>
            <small class="text-secondary">{{ $room->isDirect() ? 'Birbaşa söhbət' : $room->type->label() . ' otaq' }}</small>
            <span id="online-count" class="online-text ms-2"></span>
        </div>
        @unless ($room->isDirect())
            <button type="button" class="btn btn-quiet btn-sm flex-shrink-0"
                    data-bs-toggle="offcanvas" data-bs-target="#roomPanel">
                Üzvlər ({{ $members->count() }})
            </button>
        @endunless
    </div>

    <div class="chat-scroll">
        {{-- data-* atributlarını chat.js və unread.js oxuyur --}}
        <div id="messages" class="chat-messages" aria-live="polite" aria-label="Mesajlar" role="log" tabindex="0"
             data-room-id="{{ $room->id }}"
             data-user-id="{{ auth()->id() }}"
             data-direct="{{ $room->isDirect() ? 1 : 0 }}"
             data-read-url="{{ route('rooms.read', $room) }}"
             data-messages-url="{{ route('rooms.messages.store', $room) }}"
             data-leave-url="{{ route('rooms.index') }}"
             data-live="{{ $beforeId ? 0 : 1 }}">

            @if ($hasMore)
                <div class="text-center" id="older">
                    <a href="{{ route('rooms.show', [$room, 'before' => $messages->first()->id]) }}"
                       class="btn btn-quiet btn-sm">Köhnə mesajları yüklə</a>
                </div>
            @endif

            @if ($beforeId)
                <div class="text-center mt-2">
                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-primary btn-sm">Ən yeni mesajlara qayıt</a>
                </div>
            @endif

            @forelse ($messages as $message)
                @include('rooms._message', ['message' => $message, 'room' => $room, 'isOwner' => $isOwner])
            @empty
                <div class="text-center text-secondary py-5" id="empty">Hələ mesaj yoxdur. İlk mesajı siz yazın.</div>
            @endforelse
        </div>

        <button type="button" id="jump" class="btn btn-primary btn-sm shadow d-none">↓ Yeni mesaj</button>
    </div>

    <form id="composer" method="POST" action="{{ route('rooms.messages.store', $room) }}" class="composer">
        @csrf
        <div id="chat-error" class="alert alert-danger py-2 my-2 d-none" role="alert"></div>

        <div class="composer-status">
            <span id="typing" class="text-truncate"></span>
            <span class="composer-hint text-nowrap">Enter göndərir, Shift+Enter yeni sətir açır</span>
        </div>

        <div class="composer-box">
            <textarea id="body" name="body" rows="1" maxlength="2000"
                      placeholder="Mesaj yazın" aria-label="Mesaj" required autofocus>{{ old('body') }}</textarea>
            <button class="btn btn-primary">Göndər</button>
        </div>
    </form>
</section>

{{-- Sağdan açılan panel (birbaşa söhbətdə yoxdur) --}}
@unless ($room->isDirect())
<div class="offcanvas offcanvas-end" tabindex="-1" id="roomPanel" aria-labelledby="roomPanelTitle">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5" id="roomPanelTitle"># {{ $room->name }}</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Bağla"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-4">
        @can('manage', $room)
            <form method="POST" action="{{ route('rooms.members.store', $room) }}">
                @csrf
                <label class="form-label" for="member-email">Üzv əlavə et</label>
                <div class="input-group">
                    <input type="email" id="member-email" name="email" class="form-control" placeholder="ad@example.com" required>
                    <button class="btn btn-primary">Əlavə et</button>
                </div>
            </form>

            <form method="POST" action="{{ route('rooms.update', $room) }}">
                @csrf
                @method('PUT')
                <label class="form-label" for="room-name">Otağın adı</label>
                <div class="input-group">
                    <input type="text" id="room-name" name="name" value="{{ $room->name }}" maxlength="50" class="form-control" required>
                    <button class="btn btn-quiet">Saxla</button>
                </div>
            </form>
        @endcan

        <div>
            <h3 class="h6">Üzvlər</h3>
            <ul class="list-group list-group-flush">
                @foreach ($members as $member)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center"
                        data-member-id="{{ $member->id }}">
                        <span class="d-flex align-items-center gap-2">
                            <span class="avatar avatar-sm" style="background: {{ $member->avatarColor() }}" aria-hidden="true">{{ $member->initial() }}</span>
                            {{ $member->name }}
                            @if ($member->id === $room->owner_id)
                                <span class="owner-tag">sahib</span>
                            @endif
                            <small class="online-label online-text d-none">● onlayn</small>
                        </span>
                        <span class="d-flex">
                            @if ($member->id !== auth()->id())
                                <form method="POST" action="{{ route('direct.store') }}">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $member->id }}">
                                    <button class="btn btn-link btn-sm text-decoration-none">Yaz</button>
                                </form>
                            @endif
                            @can('kick', [$room, $member])
                                <form method="POST" action="{{ route('rooms.members.destroy', [$room, $member]) }}"
                                      onsubmit="return confirm('Üzv otaqdan çıxarılsın?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link btn-sm link-danger text-decoration-none">Çıxar</button>
                                </form>
                            @endcan
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-auto">
            @can('leave', $room)
                <form method="POST" action="{{ route('rooms.leave', $room) }}"
                      onsubmit="return confirm('Otağı tərk edirsiniz?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger w-100">Otağı tərk et</button>
                </form>
            @endcan
            @can('manage', $room)
                <form method="POST" action="{{ route('rooms.destroy', $room) }}"
                      onsubmit="return confirm('Otaq və bütün mesajlar silinəcək. Əminsiniz?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger w-100">Otağı sil</button>
                </form>
            @endcan
        </div>
    </div>
</div>
@endunless

<script>
    // Səhifə açılanda ən aşağıya (və ya tarixçədə yuxarıya) sürüşdürür
    const messagesBox = document.getElementById('messages');
    messagesBox.scrollTop = {{ $beforeId ? 0 : 'messagesBox.scrollHeight' }};

    // Enter göndərir, Shift+Enter yeni sətir açır
    const bodyInput = document.getElementById('body');
    bodyInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if (bodyInput.value.trim()) bodyInput.form.requestSubmit();
        }
    });
</script>
@endsection