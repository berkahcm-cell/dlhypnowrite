<?php

namespace App\Notifications;

use App\Models\DiscussionPost;
use App\Models\DiscussionTopic;
use Illuminate\Support\Str;

class DiscussionReplyNotification extends BaseNotification
{
    public function __construct(public DiscussionTopic $topic, public DiscussionPost $post)
    {
        $this->post->loadMissing('author');
        $this->topic->loadMissing('classRoom.course');
    }

    protected function category(): string
    {
        return 'discussions';
    }

    protected function notificationType(): string
    {
        return 'discussion_reply';
    }

    protected function title(): string
    {
        return 'Balasan baru: '.$this->topic->title;
    }

    protected function message(): string
    {
        return ($this->post->author?->name ?? 'Seorang pengguna').' membalas: '.Str::limit($this->post->body, 180);
    }

    protected function url(): string
    {
        return route('discussions.show', $this->topic);
    }

    protected function icon(): string
    {
        return 'chat-dots';
    }
}
