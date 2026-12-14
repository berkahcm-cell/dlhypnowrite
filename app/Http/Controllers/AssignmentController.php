<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function show(Request $request, Assignment $assignment): View
    {
        $user = $request->user();
        $class = $assignment->classRoom;

        abort_unless($user->canAccessClass($class), 403);
        abort_if(! $assignment->is_published && ! $user->isAdmin() && $assignment->created_by !== $user->id, 404);

        $submission = null;
        $submissions = collect();

        if ($user->isStudent()) {
            $submission = Submission::where('assignment_id', $assignment->id)
                ->where('user_id', $user->id)
                ->with('versions')
                ->first();
        } else {
            $submissions = Submission::where('assignment_id', $assignment->id)
                ->with('student')
                ->orderByDesc('submitted_at')
                ->get();
        }

        return view('assignments.show', [
            'assignment' => $assignment->load('classRoom.course'),
            'submission' => $submission,
            'submissions' => $submissions,
        ]);
    }
}
