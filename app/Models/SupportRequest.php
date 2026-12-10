<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportRequest extends Model
{
    protected $fillable = ['user_id', 'responded_by', 'subject', 'message', 'status', 'staff_response', 'responded_at'];

    protected function casts(): array
    {
        return [
            'subject' => 'encrypted',
            'message' => 'encrypted',
            'staff_response' => 'encrypted',
            'responded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
