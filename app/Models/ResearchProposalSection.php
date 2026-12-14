<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchProposalSection extends Model
{
    protected $fillable = [
        'research_proposal_id', 'key', 'title', 'content', 'sort_order',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(ResearchProposal::class, 'research_proposal_id');
    }
}
