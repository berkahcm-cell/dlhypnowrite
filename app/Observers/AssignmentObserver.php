<?php

namespace App\Observers;

use App\Models\Assignment;
use App\Notifications\AssignmentPublishedNotification;
use Illuminate\Support\Facades\Notification;

class AssignmentObserver
{
    public function created(Assignment $assignment): void
    {
        if ($assignment->is_published) {
            $this->notifyStudents($assignment);
        }
    }

    public function updated(Assignment $assignment): void
    {
        if ($assignment->wasChanged('is_published') && $assignment->is_published) {
            $this->notifyStudents($assignment);
        }
    }

    private function notifyStudents(Assignment $assignment): void
    {
        $students = $assignment->classRoom?->students()
            ->wherePivot('status', 'active')
            ->get() ?? collect();

        if ($students->isNotEmpty()) {
            Notification::send($students, new AssignmentPublishedNotification($assignment));
        }
    }
}
