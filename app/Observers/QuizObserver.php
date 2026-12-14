<?php

namespace App\Observers;

use App\Models\Quiz;
use App\Notifications\QuizPublishedNotification;
use Illuminate\Support\Facades\Notification;

class QuizObserver
{
    public function created(Quiz $quiz): void
    {
        if ($quiz->is_published) {
            $this->notifyStudents($quiz);
        }
    }

    public function updated(Quiz $quiz): void
    {
        if ($quiz->wasChanged('is_published') && $quiz->is_published) {
            $this->notifyStudents($quiz);
        }
    }

    private function notifyStudents(Quiz $quiz): void
    {
        $students = $quiz->classRoom?->students()
            ->wherePivot('status', 'active')
            ->get() ?? collect();

        if ($students->isNotEmpty()) {
            Notification::send($students, new QuizPublishedNotification($quiz));
        }
    }
}
