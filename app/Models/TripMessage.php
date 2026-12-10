<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripMessage extends Model
{
    protected $fillable = ['trip_id', 'user_id', 'author_name', 'body'];

    protected function casts(): array
    {
        return ['body' => 'encrypted'];
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->user?->name ?? $this->author_name ?? 'Trip guest';
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
