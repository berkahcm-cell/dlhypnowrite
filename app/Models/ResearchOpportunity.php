<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchOpportunity extends Model
{
    protected $fillable = [
        'created_by', 'title', 'type', 'organizer', 'description',
        'requirements', 'deadline', 'source_url', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['deadline' => 'date', 'verified_at' => 'datetime'];
    }

    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'competition' => 'Kompetisi',
            'seminar' => 'Seminar',
            'workshop' => 'Workshop',
            'call_for_papers' => 'Call for Papers',
            'scholarship' => 'Beasiswa',
            default => 'Hibah',
        };
    }

    public function typeBadge(): string
    {
        return match ($this->type) {
            'competition' => 'danger',
            'seminar' => 'info',
            'workshop' => 'info',
            'call_for_papers' => 'primary',
            'scholarship' => 'warning',
            default => 'success',
        };
    }
}
