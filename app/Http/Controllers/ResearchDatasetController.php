<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ResearchDataset;
use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResearchDatasetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $datasets = ResearchDataset::query()
            ->with(['owner', 'project.members'])
            ->latest()
            ->get()
            ->filter(fn (ResearchDataset $dataset) => $this->canAccess($dataset, $user))
            ->values();

        $projects = ResearchProject::query()
            ->when($user->isStudent(), fn ($query) => $query->where(function ($query) use ($user) {
                $query->where('leader_id', $user->id)
                    ->orWhereHas('members', fn ($query) => $query->where('users.id', $user->id));
            }))
            ->orderBy('title')
            ->get();

        return view('research.datasets.index', compact('datasets', 'projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'research_project_id' => ['nullable', 'integer', 'exists:research_projects,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['nullable', 'string', 'max:80'],
            'source' => ['nullable', 'string', 'max:200'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'method' => ['nullable', 'string', 'max:200'],
            'license' => ['nullable', 'string', 'max:80'],
            'access_level' => ['required', 'in:public,restricted,private'],
            'file' => ['required', 'file', 'mimes:csv,txt,json,pdf,doc,docx,xls,xlsx,zip', 'max:20480'],
        ], [
            'file.required' => 'Pilih file dataset yang akan diunggah.',
            'file.mimes' => 'Format file harus CSV, TXT, JSON, PDF, DOC/DOCX, XLS/XLSX, atau ZIP.',
            'file.max' => 'Ukuran file dataset maksimal 20 MB.',
        ]);

        if (! empty($validated['research_project_id'])) {
            $project = ResearchProject::with('members')->findOrFail($validated['research_project_id']);
            abort_unless($this->canUseProject($user, $project), 403);
        }

        $filePath = $request->file('file')->store('datasets/'.$user->id, 'local');

        $dataset = ResearchDataset::create([
            'research_project_id' => $validated['research_project_id'] ?? null,
            'owner_id' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'] ?? null,
            'source' => $validated['source'] ?? null,
            'year' => $validated['year'] ?? null,
            'method' => $validated['method'] ?? null,
            'license' => $validated['license'] ?? 'private',
            'access_level' => $validated['access_level'],
            'file_path' => $filePath,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'event' => 'dataset.uploaded',
            'subject_type' => ResearchDataset::class,
            'subject_id' => $dataset->id,
            'description' => 'Mengunggah dataset: '.$dataset->title,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('research.datasets.index')
            ->with('status', 'Dataset "'.$dataset->title.'" berhasil diunggah.');
    }

    public function download(Request $request, ResearchDataset $dataset): StreamedResponse|RedirectResponse
    {
        $this->authorizeAccess($request, $dataset);

        if (! $dataset->file_path || ! Storage::disk('local')->exists($dataset->file_path)) {
            return back()->withErrors(['dataset' => 'File dataset tidak tersedia.']);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'event' => 'dataset.downloaded',
            'subject_type' => ResearchDataset::class,
            'subject_id' => $dataset->id,
            'description' => 'Mengunduh dataset: '.$dataset->title,
            'ip_address' => $request->ip(),
        ]);

        return Storage::disk('local')->download(
            $dataset->file_path,
            str()->slug($dataset->title).'.'.pathinfo($dataset->file_path, PATHINFO_EXTENSION),
        );
    }

    public function destroy(Request $request, ResearchDataset $dataset): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $dataset->owner_id === $user->id, 403);

        if ($dataset->file_path) {
            Storage::disk('local')->delete($dataset->file_path);
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'event' => 'dataset.deleted',
            'subject_type' => ResearchDataset::class,
            'subject_id' => $dataset->id,
            'description' => 'Menghapus dataset: '.$dataset->title,
            'ip_address' => $request->ip(),
        ]);

        $dataset->delete();

        return redirect()->route('research.datasets.index')->with('status', 'Dataset berhasil dihapus.');
    }

    private function authorizeAccess(Request $request, ResearchDataset $dataset): void
    {
        abort_unless($this->canAccess($dataset->loadMissing(['project.members']), $request->user()), 403);
    }

    private function canAccess(ResearchDataset $dataset, User $user): bool
    {
        if ($user->isAdmin() || $dataset->owner_id === $user->id) {
            return true;
        }

        if ($dataset->access_level === 'public') {
            return true;
        }

        if ($dataset->access_level === 'restricted') {
            if ($user->isLecturer()) {
                return true;
            }

            return $dataset->project !== null
                && ($dataset->project->leader_id === $user->id
                    || $dataset->project->members->contains('id', $user->id));
        }

        return false;
    }

    private function canUseProject(User $user, ResearchProject $project): bool
    {
        return $user->isAdmin()
            || $user->isLecturer()
            || $project->leader_id === $user->id
            || $project->members->contains('id', $user->id);
    }
}
