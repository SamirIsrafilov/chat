@extends('layouts.app')

@section('title', $room->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0"># {{ $room->name }}</h4>
            <small class="text-muted">
                {{ $room->type->label() }} otaq · sahib: {{ $room->owner?->name ?? 'yoxdur' }}
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary btn-sm">Geri</a>

            @can('leave', $room)
                <form method="POST" action="{{ route('rooms.leave', $room) }}"
                      onsubmit="return confirm('Otağı tərk edirsiniz?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-warning btn-sm">Tərk et</button>
                </form>
            @endcan

            @can('manage', $room)
                <form method="POST" action="{{ route('rooms.destroy', $room) }}"
                      onsubmit="return confirm('Otaq və bütün mesajlar silinəcək. Əminsiniz?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Otağı sil</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body text-muted text-center py-5">
                    Mesajlaşma Mərhələ 5-də əlavə olunacaq.
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @can('manage', $room)
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h6>Ad dəyiş</h6>
                        <form method="POST" action="{{ route('rooms.update', $room) }}" class="input-group input-group-sm mb-3">
                            @csrf @method('PUT')
                            <input type="text" name="name" value="{{ old('name', $room->name) }}" maxlength="50"
                                   class="form-control" required>
                            <button class="btn btn-outline-success">Saxla</button>
                        </form>

                        <h6>Üzv əlavə et</h6>
                        <form method="POST" action="{{ route('rooms.members.store', $room) }}" class="input-group input-group-sm">
                            @csrf
                            <input type="email" name="email" class="form-control" placeholder="email" required>
                            <button class="btn btn-outline-primary">Əlavə et</button>
                        </form>
                    </div>
                </div>
            @endcan

            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">Üzvlər ({{ $members->count() }})</div>
                <ul class="list-group list-group-flush">
                    @foreach ($members as $member)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                {{ $member->name }}
                                @if ($member->id === $room->owner_id)
                                    <span class="badge text-bg-warning">sahib</span>
                                @endif
                            </span>
                            @can('kick', [$room, $member])
                                <form method="POST" action="{{ route('rooms.members.destroy', [$room, $member]) }}"
                                      onsubmit="return confirm('{{ $member->name }} çıxarılsın?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Çıxar</button>
                                </form>
                            @endcan
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection