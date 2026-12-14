<?php

namespace App\Notifications;

use App\Models\Assignment;

class DeadlineReminderNotification extends BaseNotification
{
    public function __construct(public Assignment $assignment)
    {
    }

    protected function category(): string
    {
        return 'deadlines';
    }

    protected function notificationType(): string
    {
        return 'deadline_reminder';
    }

    protected function title(): string
    {
        return 'Tenggat mendekat: '.$this->assignment->title;
    }

    protected function message(): string
    {
        return 'Tugas '.$this->assignment->title.' di '.$this->assignment->classRoom?->course?->name.' akan berakhir pada '.$this->assignment->due_at->translatedFormat('d M Y, H:i').'. Segera kumpulkan karya Anda.';
    }

    protected function url(): string
    {
        return route('assignments.show', $this->assignment);
    }

    protected function icon(): string
    {
        return 'alarm';
    }
}
