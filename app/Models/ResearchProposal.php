<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResearchProposal extends Model
{
    protected $fillable = [
        'research_idea_id', 'user_id', 'reviewer_id', 'title', 'abstract',
        'content', 'status', 'review_notes', 'submitted_at', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime', 'reviewed_at' => 'datetime'];
    }

    public function idea(): BelongsTo
    {
        return $this->belongsTo(ResearchIdea::class, 'research_idea_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ResearchProposalSection::class)->orderBy('sort_order');
    }
}
