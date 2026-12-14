<?php

namespace App\Observers;

use App\Models\ResearchIdea;
use App\Notifications\ResearchIdeaReviewedNotification;

class ResearchIdeaObserver
{
    public function updated(ResearchIdea $idea): void
    {
        if (! $idea->wasChanged('reviewed_at')) {
            return;
        }

        if (! $idea->reviewed_by || $idea->reviewed_by === $idea->user_id) {
            return;
        }

        $idea->user?->notify(new ResearchIdeaReviewedNotification($idea));
    }
}
