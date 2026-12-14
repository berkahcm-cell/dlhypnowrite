<?php

namespace App\Http\Controllers;

use App\Enums\MaterialStatus;
use App\Models\ClassRoom;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $courses = Course::query()
            ->with('lecturer')
            ->withCount('classes')
            ->when($user->isStudent(), fn ($q) => $q->whereHas('classes.students', fn ($q) => $q->where('users.id', $user->id)))
            ->when($user->isLecturer(), fn ($q) => $q->where('lecturer_id', $user->id))
            ->latest()
            ->paginate(9);

        return view('courses.index', compact('courses'));
    }

    public function show(Request $request, Course $course): View
    {
        $user = $request->user();

        $classQuery = $course->classes()->withCount('students');

        if ($user->isStudent()) {
            $classQuery->whereHas('students', fn ($q) => $q->where('users.id', $user->id));
        } elseif ($user->isLecturer()) {
            abort_unless($course->lecturer_id === $user->id, 403);
        }

        $classes = $classQuery->get();

        abort_if($classes->isEmpty() && ! $user->isAdmin(), 403);

        $classIds = $classes->pluck('id');

        return view('courses.show', [
            'course' => $course->load('lecturer'),
            'classes' => $classes,
            'materials' => $course->classes()
                ->whereIn('id', $classIds)
                ->with(['materials' => fn ($q) => $q->where('status', MaterialStatus::Published)->latest('published_at')])
                ->get()
                ->flatMap->materials
                ->sortByDesc('published_at')
                ->values(),
            'assignments' => \App\Models\Assignment::whereIn('class_id', $classIds)
                ->where('is_published', true)
                ->orderBy('due_at')
                ->get(),
            'topics' => \App\Models\DiscussionTopic::whereIn('class_id', $classIds)
                ->with(['author', 'classRoom'])
                ->withCount('posts')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
