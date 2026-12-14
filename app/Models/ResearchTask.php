<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchTask extends Model
{
    protected $fillable = [
        'research_project_id', 'assignee_id', 'title', 'description',
        'due_at', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['due_at' => 'date'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(ResearchProject::class, 'research_project_id');
    }
}
