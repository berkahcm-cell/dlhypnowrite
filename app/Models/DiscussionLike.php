<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscussionLike extends Model
{
    protected $fillable = ['discussion_post_id', 'user_id'];
}
