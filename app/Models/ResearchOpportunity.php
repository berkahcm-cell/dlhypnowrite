<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchOpportunity extends Model
{
    protected $fillable = [
        'created_by', 'title', 'type', 'organizer', 'description',
        'requirements', 'deadline', 'source_url', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['deadline' => 'date', 'verified_at' => 'datetime'];
    }
}
