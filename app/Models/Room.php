<?php

namespace App\Models;

use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;





class Room extends Model
{
    /** @use HasFactory<\Database\Factories\RoomFactory> */
    use HasFactory;

    protected $fillable = ['name'];


    protected function casts(): array
    {
        return [
            'type' => RoomType::class
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('last_read_message_id', 'joined_at');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function isDirect(): bool
    {
        return $this->type === RoomType::Direct;
    }

    public function isMember(User $user): bool
    {
        return $this->users()->whereKey($user->id)->exists();
    }

    public function addMember(User $user): void
    {
        DB::table('room_user')->insertOrIgnore([
            'room_id' => $this->id,
            'user_id' => $user->id,
            'last_read_message_id' => $this->messages()->max('id'),
        ]);
    }



    public static function directBetween(User $a, User $b): self{
        $key=min($a->id, $b->id) . ':' . max($a->id, $b->id);
        $find=fn()=>self::where('direct_key', $key)->first();


        if($room = $find()){
            return $room;
        }

        try{
            return DB::transaction(function () use ($a, $b, $key){
                $room=new self();
                $room->type=RoomType::Direct;
                $room->direct_key=$key;
                $room->save();
                $room->users()->attach([$a->id, $b->id]);

                return $room;

            });
        }
        catch (UniqueConstraintViolationException){
            return $find();
        }
    }


    public function partnerFor(User $viewer): ?User{
        return $this->users->firstWhere('id','!=', $viewer->id);
    }

    public function titleFor(User $viewer):string{
        return $this->isDirect()
        ?($this->partnerFor($viewer)?->name ?? 'Silinmis istifadece')
        : $this->name;
    }


   public function markRead(User $user, int $messageId): void
{
    DB::table('room_user')
        ->where('room_id', $this->id)
        ->where('user_id', $user->id)
        ->where(fn ($q) => $q
            ->whereNull('last_read_message_id')
            ->orWhere('last_read_message_id', '<', $messageId))
        ->update(['last_read_message_id' => $messageId]);
}


    public function scopeWithUnreadCount(Builder $query, User $user):Builder{
        return $query->withCount(['messages as unread_count' => fn(Builder $q)=> $q
        ->where('messages.user_id', '!=', $user->id)
        ->where('messages.id', '>',fn($sub)=> $sub
        ->selectRaw('COALESCE(MAX(room_user.last_read_message_id), 0)')
        ->from('room_user')
        ->whereColumn('room_user.room_id', 'messages.room_id')
        ->where('room_user.user_id', $user->id))]);
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->whereHas('users', fn($q) => $q->whereKey($user->id));
    }


   public static function listFor(User $user, int $activeId = 0): array
{
    [$direct, $groups] = self::forUser($user)
        ->withUnreadCount($user)
        ->withCount('users')
        ->withMax('messages', 'id')
        ->get()
        ->partition(fn (Room $room) => $room->isDirect());

    $direct->load('users:id,name');

    return [
        $groups->sortBy(fn (Room $room) => mb_strtolower($room->name))->values(),
        $direct->filter(fn (Room $room) => $room->messages_max_id || $room->id === $activeId)
            ->sortByDesc('messages_max_id')->values(),
    ];
}
}
