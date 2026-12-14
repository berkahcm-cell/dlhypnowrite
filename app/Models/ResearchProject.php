<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResearchProject extends Model
{
    protected $fillable = [
        'code', 'title', 'leader_id', 'description', 'field', 'status',
        'start_date', 'end_date', 'progress', 'funding_source', 'budget',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'budget' => 'decimal:2',
        ];
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'research_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ResearchTask::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ResearchMilestone::class);
    }

    public function datasets(): HasMany
    {
        return $this->hasMany(ResearchDataset::class);
    }
}
