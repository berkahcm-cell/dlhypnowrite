<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchReference extends Model
{
    protected $fillable = [
        'user_id', 'title', 'authors', 'year', 'journal', 'doi',
        'url', 'source', 'category', 'notes', 'accessed_at',
    ];

    protected function casts(): array
    {
        return ['accessed_at' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
