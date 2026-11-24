<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'destination',
        'start_date',
        'end_date',
        'travelers',
        'group_budget',
        'travel_style',
        'activities',
        'activity_schedule',
        'place_activity_schedule',
        'activity_date',
        'share_token',
        'share_permission',
        'share_enabled',
        'is_public',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'activity_date' => 'date',
            'travelers' => 'integer',
            'group_budget' => 'integer',
            'activities' => 'array',
            'activity_schedule' => 'array',
            'place_activity_schedule' => 'array',
            'share_enabled' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(TripInvitation::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(BudgetExpense::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TripMessage::class);
    }
}
