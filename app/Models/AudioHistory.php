<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AudioHistory extends Model
{
    protected $fillable = ['user_id', 'hypno_content_id', 'played_seconds', 'played_at'];

    protected function casts(): array
    {
        return ['played_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(HypnoContent::class, 'hypno_content_id');
    }
}
