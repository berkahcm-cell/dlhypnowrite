<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PwaDevice extends Model
{
    protected $fillable = [
        'user_id', 'device_id', 'name', 'browser', 'platform',
        'push_subscription', 'is_active', 'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'push_subscription' => 'array',
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
