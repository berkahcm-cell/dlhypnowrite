<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchDataset extends Model
{
    protected $fillable = [
        'research_project_id', 'owner_id', 'title', 'description', 'category',
        'source', 'year', 'method', 'license', 'access_level', 'file_path',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(ResearchProject::class, 'research_project_id');
    }

    public function accessLabel(): string
    {
        return match ($this->access_level) {
            'public' => 'Publik',
            'restricted' => 'Terbatas',
            default => 'Privat',
        };
    }

    public function accessBadge(): string
    {
        return match ($this->access_level) {
            'public' => 'success',
            'restricted' => 'warning',
            default => 'secondary',
        };
    }
}
