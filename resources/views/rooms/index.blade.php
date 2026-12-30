@extends('layouts.app')

@section('title', 'Otaqlar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Otaqlar</h1>
    <div class="d-flex gap-2">
        <input type="search" id="room-filter" class="form-control" placeholder="Otaq axtar" aria-label="Otaq axtar">
        <button type="button" class="btn btn-primary text-nowrap" data-bs-toggle="collapse" data-bs-target="#newRoom"
                aria-expanded="{{ $errors->hasAny(['name', 'type']) ? 'true' : 'false' }}" aria-controls="newRoom">Yeni otaq</button>
    </div>
</div>

<div class="collapse {{ $errors->hasAny(['name', 'type']) ? 'show' : '' }}" id="newRoom">
    <form method="POST" action="{{ route('rooms.store') }}" class="panel p-3 mb-4">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="name">Otağın adı</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="50" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="type">Kim qoşula bilər</label>
                <select id="type" name="type" class="form-select">
                    <option value="public" @selected(old('type') === 'public')>Hamı (açıq)</option>
                    <option value="private" @selected(old('type') === 'private')>Yalnız əlavə etdiklərim (özəl)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Otaq yarat</button>
            </div>
        </div>
    </form>
</div>

<div class="row g-4">
    <section class="col-lg-7">
        <h2 class="h6 mb-2">Otaqlarım ({{ $myRooms->count() }})</h2>
        <div class="panel overflow-hidden">
            @forelse ($myRooms as $room)
                <a href="{{ route('rooms.show', $room) }}" class="room-row" data-room-name="{{ $room->name }}">
                    <span class="room-mark" aria-hidden="true">#</span>
                    <span class="flex-grow-1 text-truncate fw-semibold">{{ $room->name }}</span>
                    <span class="unread {{ $room->unread_count ? '' : 'd-none' }}" data-unread-for="{{ $room->id }}">{{ $room->unread_count }}</span>
                    <small class="text-secondary text-nowrap">{{ $room->type->label() }}, {{ $room->users_count }} üzv</small>
                </a>
            @empty
                <p class="text-secondary p-4 mb-0">Hələ heç bir otağa üzv deyilsiniz. Yeni otaq yaradın və ya açıq otağa birləşin.</p>
            @endforelse
        </div>

        <h2 class="h6 mt-4 mb-2">Birbaşa söhbətlər</h2>
        <div class="panel overflow-hidden">
            <form method="POST" action="{{ route('direct.store') }}" class="p-3 border-bottom">
                @csrf
                <label class="form-label" for="direct-email">Kimə yazmaq istəyirsiniz?</label>
                <div class="input-group">
                    <input type="email" id="direct-email" name="email" value="{{ old('email') }}" class="form-control"
                           placeholder="ad@example.com" required>
                    <button class="btn btn-primary">Yaz</button>
                </div>
            </form>
            @foreach ($directRooms as $room)
                @php($title = $room->titleFor(auth()->user()))
                <a href="{{ route('rooms.show', $room) }}" class="room-row" data-room-name="{{ $title }}">
                    <span class="avatar" style="background: {{ $room->partnerFor(auth()->user())?->avatarColor() ?? 'gray' }}" aria-hidden="true">{{ mb_substr($title, 0, 1) }}</span>
                    <span class="flex-grow-1 text-truncate fw-semibold">{{ $title }}</span>
                    <span class="unread {{ $room->unread_count ? '' : 'd-none' }}" data-unread-for="{{ $room->id }}">{{ $room->unread_count }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="col-lg-5">
        <h2 class="h6 mb-2">Qoşula biləcəyiniz açıq otaqlar</h2>
        <div class="panel overflow-hidden">
            @forelse ($openRooms as $room)
                <div class="room-row" data-room-name="{{ $room->name }}">
                    <span class="room-mark" aria-hidden="true">#</span>
                    <span class="flex-grow-1 text-truncate">
                        <span class="fw-semibold">{{ $room->name }}</span><br>
                        <small class="text-secondary">{{ $room->users_count }} üzv</small>
                    </span>
                    <form method="POST" action="{{ route('rooms.join', $room) }}">
                        @csrf
                        <button class="btn btn-quiet btn-sm">Birləş</button>
                    </form>
                </div>
            @empty
                <p class="text-secondary p-4 mb-0">Hazırda qoşula biləcəyiniz açıq otaq yoxdur.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection