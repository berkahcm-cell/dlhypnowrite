<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PwaSyncLog extends Model
{
    protected $fillable = [
        'user_id', 'device_id', 'entity_type', 'entity_id',
        'action', 'status', 'message', 'payload',
    ];

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
