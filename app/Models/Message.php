<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    /** @use HasFactory<\Database\Factories\MessageFactory> */
    use HasFactory,SoftDeletes;

    protected $fillable = ['body'];

    protected function casts():array{
        return ['edited_at'=>'datetime'];
    }

    public function room():BelongsTo{
        return $this->belongsTo(Room::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
