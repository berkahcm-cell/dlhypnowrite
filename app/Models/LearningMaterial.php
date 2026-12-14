<?php

namespace App\Models;

use App\Enums\MaterialStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningMaterial extends Model
{
    protected $fillable = [
        'material_category_id', 'class_id', 'created_by', 'title', 'slug',
        'type', 'content', 'file_path', 'external_url', 'thumbnail_path',
        'status', 'published_at', 'estimated_minutes',
    ];

    protected function casts(): array
    {
        return [
            'status' => MaterialStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'material_category_id');
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(MaterialProgress::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', MaterialStatus::Published);
    }

    public function isPublished(): bool
    {
        return $this->status === MaterialStatus::Published;
    }
}
