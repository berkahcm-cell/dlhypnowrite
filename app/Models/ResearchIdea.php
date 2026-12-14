<?php

namespace App\Models;

use App\Enums\ResearchIdeaStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResearchIdea extends Model
{
    protected $fillable = [
        'user_id', 'title', 'background', 'problem', 'objective', 'novelty',
        'keywords', 'field', 'status', 'review_notes', 'reviewed_by', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ResearchIdeaStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(ResearchProposal::class);
    }
}
