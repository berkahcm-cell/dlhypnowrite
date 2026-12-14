<?php

namespace App\Notifications;

use App\Models\LearningMaterial;

class MaterialPublishedNotification extends BaseNotification
{
    public function __construct(public LearningMaterial $material)
    {
    }

    protected function category(): string
    {
        return 'materials';
    }

    protected function notificationType(): string
    {
        return 'material_published';
    }

    protected function title(): string
    {
        return 'Materi baru: '.$this->material->title;
    }

    protected function message(): string
    {
        $class = $this->material->classRoom;
        $context = $class
            ? ($class->course?->name.' — '.$class->name)
            : 'Materi umum';

        return 'Materi baru telah tersedia di '.$context.'. Buka kelas untuk mulai membaca.';
    }

    protected function url(): string
    {
        return route('materials.show', $this->material);
    }

    protected function icon(): string
    {
        return 'book';
    }
}
