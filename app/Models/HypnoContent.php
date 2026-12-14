<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HypnoContent extends Model
{
    protected $fillable = [
        'title', 'category', 'description', 'audio_path',
        'duration_seconds', 'accent_color', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function histories(): HasMany
    {
        return $this->hasMany(AudioHistory::class);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'relaxation' => 'Relaksasi',
            'instrumental' => 'Instrumental',
            'focus' => 'Fokus',
            'writing_prep' => 'Persiapan Menulis',
            default => ucfirst($this->category),
        };
    }
}
