@php($mine = $message->user_id === auth()->id())
<div class="msg {{ $mine ? 'msg-mine' : '' }}"
     id="message-{{ $message->id }}" data-message-id="{{ $message->id }}"
     data-author-id="{{ $message->user_id }}"
     data-day="{{ $message->created_at->format('Y-m-d') }}"
     data-time="{{ $message->created_at->getTimestamp() }}">
    <span class="avatar" style="background: {{ $message->user->avatarColor() }}" aria-hidden="true">{{ $message->user->initial() }}</span>

    <div class="msg-body">
        <div class="msg-name {{ $mine ? 'visually-hidden' : '' }}">{{ $mine ? 'Siz' : $message->user->name }}</div>

        <div class="msg-line">
            <div class="bubble">{{ $message->body }}</div>
            <span class="msg-time">{{ $message->edited_at ? 'düzəliş edilib · ' : '' }}{{ $message->created_at->format('H:i') }}</span>

            @if ($mine || $isOwner)
                <span class="msg-tools">
                    @if ($mine)
                        <button type="button" class="btn btn-link text-decoration-none"
                                data-bs-toggle="collapse" data-bs-target="#edit-{{ $message->id }}">düzəliş</button>
                    @endif
                    <form method="POST" action="{{ route('rooms.messages.destroy', [$room, $message]) }}"
                          onsubmit="return confirm('Mesaj silinsin?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-link link-danger text-decoration-none">sil</button>
                    </form>
                </span>
            @endif
        </div>

        @if ($mine)
            <div class="collapse" id="edit-{{ $message->id }}">
                <form method="POST" action="{{ route('rooms.messages.update', [$room, $message]) }}"
                      class="input-group input-group-sm mt-2">
                    @csrf
                    @method('PATCH')
                    <textarea name="body" rows="2" maxlength="2000" class="form-control"
                              aria-label="Mesajın yeni mətni" required>{{ $message->body }}</textarea>
                    <button class="btn btn-primary">Saxla</button>
                </form>
            </div>
        @endif
    </div>
</div>