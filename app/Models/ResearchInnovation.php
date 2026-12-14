<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchInnovation extends Model
{
    protected $fillable = [
        'user_id', 'title', 'problem', 'solution', 'target_users',
        'status', 'description', 'potential', 'hki_number',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
