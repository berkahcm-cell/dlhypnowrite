<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'subject_type', 'subject_id', 'action', 'description',
    ];
}
