<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class EventRegistration extends Model
{
    protected $fillable = [
        'event_id', 'user_id', 'status', 'registration_code',
        'notes', 'registered_at', 'attended_at',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
            'attended_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (EventRegistration $registration) {
            if (! $registration->registration_code) {
                $registration->registration_code = 'EVT-'.strtoupper(Str::random(8));
            }
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['registered', 'attended'], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'attended' => 'Hadir',
            'cancelled' => 'Dibatalkan',
            default => 'Terdaftar',
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'attended' => 'success',
            'cancelled' => 'secondary',
            default => 'info',
        };
    }
}
