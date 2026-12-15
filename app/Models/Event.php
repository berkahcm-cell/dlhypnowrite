<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'type', 'title', 'slug', 'description', 'speaker', 'speaker_affiliation',
        'mode', 'location', 'meeting_url', 'poster_path', 'starts_at', 'ends_at',
        'registration_deadline', 'capacity', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class)
            ->whereIn('status', ['registered', 'attended']);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('ends_at', '>=', now());
    }

    public function isPubliclyVisible(): bool
    {
        return in_array($this->status, ['published', 'completed', 'cancelled'], true);
    }

    public function isUpcoming(): bool
    {
        return $this->status === 'published' && $this->ends_at->isFuture();
    }

    public function registrationDeadline(): \Illuminate\Support\Carbon
    {
        return $this->registration_deadline ?? $this->starts_at;
    }

    public function isRegistrationOpen(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        if (now()->greaterThan($this->registrationDeadline())) {
            return false;
        }

        return $this->ends_at->isFuture();
    }

    public function activeRegistrationCount(): int
    {
        return $this->activeRegistrations()->count();
    }

    public function remainingSeats(): ?int
    {
        if ($this->capacity === null) {
            return null;
        }

        return max(0, $this->capacity - $this->activeRegistrationCount());
    }

    public function isFull(): bool
    {
        return $this->capacity !== null && $this->activeRegistrationCount() >= $this->capacity;
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'workshop' => 'Workshop',
            default => 'Seminar',
        };
    }

    public function modeLabel(): string
    {
        return match ($this->mode) {
            'online' => 'Online',
            'hybrid' => 'Hybrid',
            default => 'Offline',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'published' => 'Akan datang',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Draft',
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'published' => 'success',
            'completed' => 'secondary',
            'cancelled' => 'danger',
            default => 'light',
        };
    }

    public function posterUrl(): ?string
    {
        if (! $this->poster_path) {
            return null;
        }

        return route('events.poster', [
            'event' => $this->slug,
            'v' => $this->updated_at?->timestamp,
        ]);
    }
}
