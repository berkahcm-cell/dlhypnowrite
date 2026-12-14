<?php

namespace App\Notifications;

use App\Enums\SubmissionStatus;
use App\Models\Submission;

class SubmissionGradedNotification extends BaseNotification
{
    public function __construct(public Submission $submission)
    {
        $this->submission->loadMissing(['assignment.classRoom.course']);
    }

    protected function category(): string
    {
        return 'feedback';
    }

    protected function notificationType(): string
    {
        return 'submission_graded';
    }

    protected function title(): string
    {
        $title = $this->submission->assignment?->title ?? 'Tugas';

        return $this->submission->status === SubmissionStatus::RevisionRequested
            ? 'Permintaan revisi: '.$title
            : 'Nilai tersedia: '.$title;
    }

    protected function message(): string
    {
        $assignment = $this->submission->assignment;
        $score = $this->submission->score !== null ? (float) $this->submission->score : null;
        $max = $assignment?->max_score !== null ? (float) $assignment->max_score : null;

        $message = $this->submission->status === SubmissionStatus::RevisionRequested
            ? 'Dosen meminta Anda merevisi tugas ini.'
            : 'Dosen telah menilai tugas Anda.';

        if ($score !== null && $max !== null) {
            $message .= ' Nilai: '.rtrim(rtrim(number_format($score, 2, ',', '.'), '0'), ',').'/'.rtrim(rtrim(number_format($max, 2, ',', '.'), '0'), ',').'.';
        }

        if ($this->submission->feedback) {
            $message .= ' Umpan balik: '.$this->submission->feedback;
        }

        return $message;
    }

    protected function url(): string
    {
        return route('assignments.show', $this->submission->assignment_id);
    }

    protected function icon(): string
    {
        return 'chat-quote';
    }
}
