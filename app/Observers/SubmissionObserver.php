<?php

namespace App\Observers;

use App\Enums\SubmissionStatus;
use App\Models\Submission;
use App\Notifications\SubmissionGradedNotification;

class SubmissionObserver
{
    public function updated(Submission $submission): void
    {
        if (! $submission->wasChanged('status')) {
            return;
        }

        if (! in_array($submission->status, [
            SubmissionStatus::Graded,
            SubmissionStatus::RevisionRequested,
        ], true)) {
            return;
        }

        $submission->student?->notify(new SubmissionGradedNotification($submission));
    }
}
