<?php

namespace App\Models;

use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Room extends Model
{
    /** @use HasFactory<\Database\Factories\RoomFactory> */
    use HasFactory;

    protected $fillable = ['name'];


    protected function casts():array{
        return ['type'=>RoomType::class
        ];
    }

    public function owner():BelongsTo{
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany{
        return $this->belongsToMany(User::class)->withPivot('last_read_message_id', 'joined_at');

    }

    public function messages(): HasMany{
        return $this->hasMany(Message::class);
    }

    public function isDirect():bool{
        return $this->type===RoomType::Direct;
    }

    public function isMember(User $user):bool{
        return $this->users()->whereKey($user->id)->exists();
    }


    public function scopeForUser(Builder $query, User $user):Builder{
        return $query->whereHas('users', fn($q)=>$q->whereKey($user->id));
    }
}
