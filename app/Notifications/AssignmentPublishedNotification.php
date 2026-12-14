<?php

namespace App\Notifications;

use App\Models\Assignment;

class AssignmentPublishedNotification extends BaseNotification
{
    public function __construct(public Assignment $assignment)
    {
    }

    protected function category(): string
    {
        return 'assignments';
    }

    protected function notificationType(): string
    {
        return 'assignment_published';
    }

    protected function title(): string
    {
        return 'Tugas baru: '.$this->assignment->title;
    }

    protected function message(): string
    {
        $class = $this->assignment->classRoom;

        return 'Tugas baru di '.($class?->course?->name ?? 'kelas').' — '.($class?->name ?? '').'. Tenggat '.$this->assignment->due_at->translatedFormat('d M Y, H:i').'.';
    }

    protected function url(): string
    {
        return route('assignments.show', $this->assignment);
    }

    protected function icon(): string
    {
        return 'pencil-square';
    }
}
