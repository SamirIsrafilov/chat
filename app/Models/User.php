<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function rooms():BelongsToMany{
        return $this->belongsToMany(Room::class)->withPivot('last_read_message_id','joined_at');
    }

    public function ownedRooms():HasMany{
        return $this->hasMany(Room::class, 'owner_id');
    }
    public function messages() : HasMany {
        return $this->hasMany(Message::class);
    }

    public function initial():string{
        return mb_strtoupper(mb_substr($this->name, 0,1));
    }


    public function avatarColor(): string{
        return 'hsl(' . (($this->id * 47)%360) . ', 55%, 42%)';
    }
}
