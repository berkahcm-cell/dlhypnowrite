<?php

namespace App\Notifications;

use App\Models\ResearchIdea;
use Illuminate\Support\Str;

class ResearchIdeaReviewedNotification extends BaseNotification
{
    public function __construct(public ResearchIdea $idea)
    {
    }

    protected function category(): string
    {
        return 'research';
    }

    protected function notificationType(): string
    {
        return 'research_idea_reviewed';
    }

    protected function title(): string
    {
        return 'Ide penelitian '.$this->idea->status->label().': '.$this->idea->title;
    }

    protected function message(): string
    {
        $message = 'Dosen memperbarui status ide penelitian Anda menjadi '.$this->idea->status->label().'.';

        if ($this->idea->review_notes) {
            $message .= ' Catatan: '.Str::limit($this->idea->review_notes, 220);
        }

        return $message;
    }

    protected function url(): string
    {
        return route('research.ideas.show', $this->idea);
    }

    protected function icon(): string
    {
        return 'lightbulb';
    }
}
