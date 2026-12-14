<?php

namespace App\Notifications;

use App\Models\ResearchProposal;
use Illuminate\Support\Str;

class ResearchProposalReviewedNotification extends BaseNotification
{
    public function __construct(public ResearchProposal $proposal)
    {
    }

    protected function category(): string
    {
        return 'research';
    }

    protected function notificationType(): string
    {
        return 'research_proposal_reviewed';
    }

    protected function title(): string
    {
        return 'Proposal '.ucfirst(str_replace('_', ' ', $this->proposal->status)).': '.$this->proposal->title;
    }

    protected function message(): string
    {
        $message = 'Dosen memperbarui status proposal penelitian Anda menjadi '.ucfirst(str_replace('_', ' ', $this->proposal->status)).'.';

        if ($this->proposal->review_notes) {
            $message .= ' Catatan: '.Str::limit($this->proposal->review_notes, 220);
        }

        return $message;
    }

    protected function url(): string
    {
        return route('research.proposals.edit', $this->proposal);
    }

    protected function icon(): string
    {
        return 'file-earmark-richtext';
    }
}
