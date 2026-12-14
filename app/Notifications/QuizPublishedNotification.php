<?php

namespace App\Notifications;

use App\Models\Quiz;

class QuizPublishedNotification extends BaseNotification
{
    public function __construct(public Quiz $quiz)
    {
    }

    protected function category(): string
    {
        return 'quiz';
    }

    protected function notificationType(): string
    {
        return 'quiz_published';
    }

    protected function title(): string
    {
        return 'Quiz baru: '.$this->quiz->title;
    }

    protected function message(): string
    {
        $duration = $this->quiz->duration_minutes ? $this->quiz->duration_minutes.' menit' : 'tanpa batas waktu';

        return 'Quiz baru tersedia di '.$this->quiz->classRoom?->course?->name.'. Durasi '.$duration.', maksimal '.$this->quiz->max_attempts.' percobaan.';
    }

    protected function url(): string
    {
        return route('quizzes.show', $this->quiz);
    }

    protected function icon(): string
    {
        return 'patch-question';
    }
}
