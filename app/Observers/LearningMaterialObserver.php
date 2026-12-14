<?php

namespace App\Observers;

use App\Models\LearningMaterial;
use App\Notifications\MaterialPublishedNotification;
use Illuminate\Support\Facades\Notification;

class LearningMaterialObserver
{
    public function created(LearningMaterial $material): void
    {
        if ($material->isPublished()) {
            $this->notifyStudents($material);
        }
    }

    public function updated(LearningMaterial $material): void
    {
        if ($material->wasChanged('status') && $material->isPublished()) {
            $this->notifyStudents($material);
        }
    }

    private function notifyStudents(LearningMaterial $material): void
    {
        $students = $material->classRoom?->students()
            ->wherePivot('status', 'active')
            ->get() ?? collect();

        if ($students->isNotEmpty()) {
            Notification::send($students, new MaterialPublishedNotification($material));
        }
    }
}
