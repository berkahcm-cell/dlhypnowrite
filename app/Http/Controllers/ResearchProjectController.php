<?php

namespace App\Http\Controllers;

use App\Models\ResearchProject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchProjectController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $projects = ResearchProject::query()
            ->with('leader')
            ->withCount(['members', 'tasks', 'milestones'])
            ->when($user->isStudent(), fn ($q) => $q->where(function ($q) use ($user) {
                $q->where('leader_id', $user->id)
                    ->orWhereHas('members', fn ($q) => $q->where('users.id', $user->id));
            }))
            ->latest()
            ->paginate(9);

        return view('research.projects.index', compact('projects'));
    }

    public function show(Request $request, ResearchProject $project): View
    {
        $user = $request->user();

        $canView = $user->isAdmin()
            || $user->isLecturer()
            || $project->leader_id === $user->id
            || $project->members()->where('users.id', $user->id)->exists();

        abort_unless($canView, 403);

        return view('research.projects.show', [
            'project' => $project->load(['leader', 'members', 'tasks', 'milestones', 'datasets']),
        ]);
    }
}
