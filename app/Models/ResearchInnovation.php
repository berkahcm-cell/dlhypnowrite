<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchInnovation extends Model
{
    protected $fillable = [
        'user_id', 'title', 'problem', 'solution', 'target_users',
        'status', 'description', 'potential', 'hki_number',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'prototype' => 'Prototipe',
            'validated' => 'Tervalidasi',
            'hki' => 'HKI',
            default => 'Ide',
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'prototype' => 'info',
            'validated' => 'success',
            'hki' => 'warning',
            default => 'secondary',
        };
    }
}
