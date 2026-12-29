@extends('layouts.app')

@section('title', 'Otaqlar')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('rooms.store') }}" class="row g-2">
                @csrf
                <div class="col-md-6">
                    <input type="text" name="name" value="{{ old('name') }}" maxlength="50"
                           class="form-control" placeholder="Yeni otağın adı" required>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="public" @selected(old('type') === 'public')>Açıq</option>
                        <option value="private" @selected(old('type') === 'private')>Özəl</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Otaq yarat</button>
                </div>
            </form>
        </div>
    </div>

    <h6 class="text-muted text-uppercase mb-2">Otaqlarım ({{ $myRooms->count() }})</h6>
    <div class="card shadow-sm mb-4">
        <ul class="list-group list-group-flush">
            @forelse ($myRooms as $room)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a href="{{ route('rooms.show', $room) }}" class="text-decoration-none fw-semibold">
                        # {{ $room->name }}
                    </a>
                    <span>
                        <span class="badge text-bg-{{ $room->type->value === 'private' ? 'dark' : 'secondary' }}">
                            {{ $room->type->label() }}
                        </span>
                        <small class="text-muted ms-2">{{ $room->users_count }} üzv</small>
                    </span>
                </li>
            @empty
                <li class="list-group-item text-muted">Hələ heç bir otağa üzv deyilsiniz.</li>
            @endforelse
        </ul>
    </div>

    <h6 class="text-muted text-uppercase mb-2">Açıq otaqlar</h6>
    <div class="card shadow-sm">
        <ul class="list-group list-group-flush">
            @forelse ($openRooms as $room)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span># {{ $room->name }} <small class="text-muted ms-2">{{ $room->users_count }} üzv</small></span>
                    <form method="POST" action="{{ route('rooms.join', $room) }}">
                        @csrf
                        <button class="btn btn-outline-primary btn-sm">Birləş</button>
                    </form>
                </li>
            @empty
                <li class="list-group-item text-muted">Qoşula biləcəyiniz açıq otaq yoxdur.</li>
            @endforelse
        </ul>
    </div>
@endsection