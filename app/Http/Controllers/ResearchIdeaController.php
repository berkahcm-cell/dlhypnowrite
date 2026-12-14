<?php

namespace App\Http\Controllers;

use App\Enums\ResearchIdeaStatus;
use App\Models\ResearchActivityLog;
use App\Models\ResearchIdea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchIdeaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $ideas = ResearchIdea::query()
            ->with(['user', 'reviewer'])
            ->when($user->isStudent(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('research.ideas.index', compact('ideas'));
    }

    public function create(): View
    {
        return view('research.ideas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'background' => ['nullable', 'string', 'max:5000'],
            'problem' => ['nullable', 'string', 'max:5000'],
            'objective' => ['nullable', 'string', 'max:5000'],
            'novelty' => ['nullable', 'string', 'max:5000'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'field' => ['nullable', 'string', 'max:120'],
            'submit' => ['nullable', 'boolean'],
        ]);

        unset($validated['submit']);

        $idea = ResearchIdea::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'status' => $request->boolean('submit') ? ResearchIdeaStatus::Submitted : ResearchIdeaStatus::Draft,
        ]);

        ResearchActivityLog::create([
            'user_id' => $request->user()->id,
            'subject_type' => ResearchIdea::class,
            'subject_id' => $idea->id,
            'action' => 'idea.created',
            'description' => 'Membuat ide penelitian: '.$idea->title,
        ]);

        return redirect()->route('research.ideas.show', $idea)->with('status', 'Ide penelitian berhasil disimpan.');
    }

    public function show(Request $request, ResearchIdea $idea): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isLecturer() || $idea->user_id === $user->id, 403);

        return view('research.ideas.show', [
            'idea' => $idea->load(['user', 'reviewer', 'proposals']),
        ]);
    }

    public function review(Request $request, ResearchIdea $idea): RedirectResponse
    {
        abort_unless($request->user()->isLecturer() || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:reviewed,approved,developed,archived'],
            'review_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $idea->update([
            'status' => ResearchIdeaStatus::from($validated['status']),
            'review_notes' => $validated['review_notes'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ResearchActivityLog::create([
            'user_id' => $request->user()->id,
            'subject_type' => ResearchIdea::class,
            'subject_id' => $idea->id,
            'action' => 'idea.reviewed',
            'description' => 'Meninjau ide penelitian: '.$idea->title,
        ]);

        return back()->with('status', 'Status dan catatan review berhasil diperbarui.');
    }
}
