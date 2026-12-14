<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\DiscussionLike;
use App\Models\DiscussionPost;
use App\Models\DiscussionTopic;
use App\Notifications\DiscussionReplyNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class DiscussionController extends Controller
{
    public function show(Request $request, DiscussionTopic $topic): View
    {
        abort_unless($request->user()->canAccessClass($topic->classRoom), 403);

        $topic->load([
            'author',
            'classRoom.course',
            'posts' => fn ($q) => $q->whereNull('parent_id')->with(['author', 'replies.author', 'likes'])->oldest(),
        ]);

        return view('discussions.show', compact('topic'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:10000'],
        ]);

        $class = ClassRoom::findOrFail($validated['class_id']);
        abort_unless($request->user()->canAccessClass($class), 403);

        $topic = DiscussionTopic::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'class_id' => $class->id,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('discussions.show', $topic)->with('status', 'Topik diskusi berhasil dibuat.');
    }

    public function reply(Request $request, DiscussionTopic $topic): RedirectResponse
    {
        abort_unless($request->user()->canAccessClass($topic->classRoom), 403);
        abort_if($topic->is_locked && ! $request->user()->isLecturer(), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:5000'],
            'parent_id' => ['nullable', 'exists:discussion_posts,id'],
        ]);

        if (! empty($validated['parent_id'])) {
            $parentBelongsToTopic = DiscussionPost::where('discussion_topic_id', $topic->id)
                ->whereKey($validated['parent_id'])
                ->exists();

            abort_unless($parentBelongsToTopic, 422, 'Balasan induk tidak berada pada topik ini.');
        }

        $post = DiscussionPost::create([
            'discussion_topic_id' => $topic->id,
            'user_id' => $request->user()->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'body' => $validated['body'],
        ]);

        $recipients = collect();

        if ($topic->user_id !== $request->user()->id) {
            $recipients->push($topic->author);
        }

        if (! empty($validated['parent_id'])) {
            $parent = DiscussionPost::find($validated['parent_id']);

            if ($parent && $parent->user_id !== $request->user()->id) {
                $recipients->push($parent->author);
            }
        }

        $recipients = $recipients->filter()->unique('id');

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new DiscussionReplyNotification($topic, $post));
        }

        return redirect()->route('discussions.show', $topic)->with('status', 'Balasan terkirim.');
    }

    public function like(Request $request, DiscussionPost $post): RedirectResponse
    {
        abort_unless($request->user()->canAccessClass($post->topic->classRoom), 403);

        $like = DiscussionLike::where('discussion_post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            DiscussionLike::create([
                'discussion_post_id' => $post->id,
                'user_id' => $request->user()->id,
            ]);
        }

        return back();
    }
}
