<?php

namespace App\Http\Controllers;

use App\Enums\MaterialStatus;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\ResearchIdea;
use App\Models\ResearchProject;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return match ($user->role) {
            UserRole::Lecturer => $this->lecturerDashboard($user),
            UserRole::Admin => $this->adminDashboard($user),
            default => $this->studentDashboard($user),
        };
    }

    private function lecturerDashboard(User $user): View
    {
        $classes = ClassRoom::where('lecturer_id', $user->id)->pluck('id');

        $stats = [
            ['label' => 'Mata Kuliah', 'value' => Course::where('lecturer_id', $user->id)->count(), 'icon' => 'journal-bookmark', 'tone' => 'purple'],
            ['label' => 'Kelas Aktif', 'value' => $classes->count(), 'icon' => 'people', 'tone' => 'violet'],
            ['label' => 'Mahasiswa', 'value' => User::whereHas('enrolledClasses', fn ($q) => $q->whereIn('classes.id', $classes))->count(), 'icon' => 'mortarboard', 'tone' => 'gold'],
            ['label' => 'Perlu Dinilai', 'value' => Submission::whereHas('assignment', fn ($q) => $q->whereIn('class_id', $classes))->where('status', '!=', SubmissionStatus::Graded)->whereNotNull('submitted_at')->count(), 'icon' => 'clipboard-check', 'tone' => 'rose'],
        ];

        return view('dashboard', [
            'stats' => $stats,
            'upcoming' => Assignment::whereIn('class_id', $classes)->with('classRoom.course')->orderBy('due_at')->take(5)->get(),
            'recentSubmissions' => Submission::whereHas('assignment', fn ($q) => $q->whereIn('class_id', $classes))
                ->with(['student', 'assignment'])
                ->whereNotNull('submitted_at')
                ->latest('submitted_at')
                ->take(5)
                ->get(),
            'recentMaterials' => LearningMaterial::whereIn('class_id', $classes)->with('classRoom.course')->latest()->take(4)->get(),
            'ideas' => ResearchIdea::with('user')->latest()->take(4)->get(),
            'projects' => ResearchProject::with('leader')->latest()->take(3)->get(),
            'students' => User::whereHas('enrolledClasses', fn ($q) => $q->whereIn('classes.id', $classes))->take(5)->get(),
        ]);
    }

    private function studentDashboard(User $user): View
    {
        $classes = $user->enrolledClasses()->pluck('classes.id');

        $stats = [
            ['label' => 'Kelas Diikuti', 'value' => $classes->count(), 'icon' => 'people', 'tone' => 'purple'],
            ['label' => 'Materi Terbit', 'value' => LearningMaterial::whereIn('class_id', $classes)->where('status', MaterialStatus::Published)->count(), 'icon' => 'book', 'tone' => 'violet'],
            ['label' => 'Tugas Aktif', 'value' => Assignment::whereIn('class_id', $classes)->where('due_at', '>=', now())->count(), 'icon' => 'pencil-square', 'tone' => 'gold'],
            ['label' => 'Nilai Masuk', 'value' => Submission::where('user_id', $user->id)->where('status', SubmissionStatus::Graded)->count(), 'icon' => 'patch-check', 'tone' => 'emerald'],
        ];

        $submissions = Submission::where('user_id', $user->id)->get()->keyBy('assignment_id');

        return view('dashboard', [
            'stats' => $stats,
            'upcoming' => Assignment::whereIn('class_id', $classes)
                ->where('is_published', true)
                ->with('classRoom.course')
                ->orderBy('due_at')
                ->take(6)
                ->get(),
            'recentSubmissions' => Submission::where('user_id', $user->id)
                ->with('assignment.classRoom.course')
                ->latest()
                ->take(5)
                ->get(),
            'recentMaterials' => LearningMaterial::whereIn('class_id', $classes)
                ->where('status', MaterialStatus::Published)
                ->with('classRoom.course')
                ->latest('published_at')
                ->take(4)
                ->get(),
            'feedback' => Submission::where('user_id', $user->id)
                ->whereNotNull('feedback')
                ->with('assignment')
                ->latest('graded_at')
                ->take(3)
                ->get(),
            'ideas' => ResearchIdea::where('user_id', $user->id)->latest()->take(4)->get(),
            'projects' => ResearchProject::where('leader_id', $user->id)
                ->orWhereHas('members', fn ($q) => $q->where('users.id', $user->id))
                ->with('leader')
                ->take(3)
                ->get(),
            'submissionMap' => $submissions,
        ]);
    }

    private function adminDashboard(User $user): View
    {
        return view('dashboard', [
            'stats' => [
                ['label' => 'Pengguna', 'value' => User::count(), 'icon' => 'people', 'tone' => 'purple'],
                ['label' => 'Mata Kuliah', 'value' => Course::count(), 'icon' => 'journal-bookmark', 'tone' => 'violet'],
                ['label' => 'Kelas', 'value' => ClassRoom::count(), 'icon' => 'easel', 'tone' => 'gold'],
                ['label' => 'Submission', 'value' => Submission::count(), 'icon' => 'clipboard-check', 'tone' => 'rose'],
            ],
            'upcoming' => collect(),
            'recentSubmissions' => Submission::with(['student', 'assignment'])->latest()->take(5)->get(),
            'recentMaterials' => LearningMaterial::latest()->take(4)->get(),
            'ideas' => ResearchIdea::latest()->take(4)->get(),
            'projects' => ResearchProject::latest()->take(3)->get(),
        ]);
    }
}
