@extends('layouts.app')

@section('title', $project->title)
@section('page-heading', $project->title)
@section('section', 'Proyek penelitian')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('research.projects.index') }}">Proyek penelitian</a></li><li class="breadcrumb-item active">{{ $project->code }}</li></ol>
</nav>
<div class="card card-clean mb-4" style="background:linear-gradient(135deg,#faf8ff,#ede9fe);">
    <div class="card-body p-4 p-lg-5">
        <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start">
            <div>
                <span class="badge badge-gold mb-2">{{ $project->code }}</span>
                <h1 class="h2 fw-bold mb-2">{{ $project->title }}</h1>
                <p class="text-muted-2 mb-3">{{ $project->description }}</p>
                <div class="d-flex flex-wrap gap-3 small text-muted-2">
                    <span><i class="bi bi-person-badge me-1 text-purple"></i>{{ $project->leader->name }}</span>
                    <span><i class="bi bi-tag me-1 text-purple"></i>{{ $project->field }}</span>
                    <span><i class="bi bi-calendar me-1 text-purple"></i>{{ $project->start_date?->translatedFormat('d M Y') }} – {{ $project->end_date?->translatedFormat('d M Y') }}</span>
                </div>
            </div>
            <span class="badge text-bg-light fs-6">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
        </div>
        <div class="mt-4">
            <div class="d-flex justify-content-between small mb-1"><span class="text-muted-2">Progres keseluruhan</span><span class="fw-bold">{{ $project->progress }}%</span></div>
            <div class="progress" style="height:10px;"><div class="progress-bar" style="width:{{ $project->progress }}%; background:linear-gradient(90deg,#7c3aed,#5b21b6);"></div></div>
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean mb-4">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-check2-square me-2 text-purple"></i>Tugas penelitian</h2>
                @forelse($project->tasks as $task)
                    <div class="list-item">
                        <span class="mini-icon"><i class="bi bi-{{ $task->status === 'done' ? 'check2' : 'circle' }}"></i></span>
                        <div class="flex-grow-1"><div class="fw-semibold small">{{ $task->title }}</div><div class="text-muted-2" style="font-size:.72rem;">Tenggat {{ $task->due_at?->translatedFormat('d M Y') ?? '—' }}</div></div>
                        <span class="badge text-bg-light align-self-center">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-check2-square"></i>Belum ada tugas.</div>
                @endforelse
            </div>
        </div>
        <div class="card card-clean">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-database me-2 text-purple"></i>Dataset penelitian</h2>
                @forelse($project->datasets as $dataset)
                    <div class="list-item">
                        <span class="mini-icon"><i class="bi bi-file-earmark-spreadsheet"></i></span>
                        <div class="flex-grow-1"><div class="fw-semibold small">{{ $dataset->title }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $dataset->category }} · {{ $dataset->year }}</div></div>
                        <span class="badge {{ $dataset->access_level === 'public' ? 'text-bg-success' : 'text-bg-secondary' }} align-self-center">{{ ucfirst($dataset->access_level) }}</span>
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-database"></i>Belum ada dataset terhubung.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Milestone</h2>
                <div class="timeline">
                    @forelse($project->milestones as $milestone)
                        <div class="timeline-item {{ $milestone->status === 'completed' ? 'done' : '' }}">
                            <div class="small fw-semibold">{{ $milestone->title }}</div>
                            <div class="text-muted-2" style="font-size:.72rem;">{{ $milestone->completed_at ? 'Selesai '.$milestone->completed_at->translatedFormat('d M') : 'Target '.$milestone->due_at?->translatedFormat('d M Y') }}</div>
                        </div>
                    @empty
                        <div class="text-muted-2 small">Belum ada milestone.</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Anggota tim</h2>
                <div class="d-flex align-items-center gap-2 mb-2"><x-user-avatar :user="$project->leader" /><div class="small"><div class="fw-semibold">{{ $project->leader->name }}</div><div class="text-muted-2" style="font-size:.72rem;">Ketua penelitian</div></div></div>
                @foreach($project->members as $member)
                    <div class="d-flex align-items-center gap-2 mb-2"><x-user-avatar :user="$member" /><div class="small"><div class="fw-semibold">{{ $member->name }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ ucfirst($member->pivot->role) }}</div></div></div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
