<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PwaNotificationLog extends Model
{
    protected $fillable = ['user_id', 'title', 'body', 'url', 'status', 'sent_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }
}
