<?php

namespace App\Observers;

use App\Models\ResearchProposal;
use App\Notifications\ResearchProposalReviewedNotification;

class ResearchProposalObserver
{
    public function updated(ResearchProposal $proposal): void
    {
        if (! $proposal->wasChanged('reviewed_at')) {
            return;
        }

        if (! $proposal->reviewer_id || $proposal->reviewer_id === $proposal->user_id) {
            return;
        }

        $proposal->user?->notify(new ResearchProposalReviewedNotification($proposal));
    }
}
