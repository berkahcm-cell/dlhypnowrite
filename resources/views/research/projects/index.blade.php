@extends('layouts.app')

@section('title', 'Proyek Penelitian')
@section('page-heading', 'Proyek penelitian')
@section('section', 'BRIN Research & Innovation')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><div class="section-kicker mb-1">Research project management</div><h1 class="page-title">Proyek penelitian</h1><p class="text-muted-2 mb-0 small">Pantau progres, anggota, tugas, milestone, dan luaran penelitian.</p></div>
    <span class="badge badge-soft align-self-center">{{ $projects->total() }} proyek</span>
</div>
<div class="row g-4">
    @forelse($projects as $project)
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('research.projects.show', $project) }}" class="card card-clean card-lift h-100 text-dark">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between"><span class="badge badge-soft">{{ $project->code }}</span><span class="badge text-bg-light">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span></div>
                    <h2 class="h5 fw-bold mt-3 mb-2">{{ $project->title }}</h2>
                    <p class="text-muted-2 small">{{ Str::limit($project->description, 120) }}</p>
                    <div class="d-flex justify-content-between small text-muted-2 mb-1"><span>Progres</span><span class="fw-bold">{{ $project->progress }}%</span></div>
                    <div class="progress mb-3" style="height:7px;"><div class="progress-bar" style="width:{{ $project->progress }}%; background:#6d28d9;"></div></div>
                    <div class="d-flex flex-wrap justify-content-between gap-2 small text-muted-2">
                        <span><i class="bi bi-people me-1"></i>{{ $project->members_count }}</span>
                        <span><i class="bi bi-check2-square me-1"></i>{{ $project->tasks_count }} tugas</span>
                        <span><i class="bi bi-flag me-1"></i>{{ $project->milestones_count }} milestone</span>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state"><i class="bi bi-diagram-3"></i><div class="fw-bold text-dark">Belum ada proyek</div><div class="small mt-1">Proyek yang melibatkan Anda akan tampil di sini.</div></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
