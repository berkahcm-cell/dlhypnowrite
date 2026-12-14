@extends('layouts.app')

@section('title', 'Ide Penelitian')
@section('page-heading', 'Research Idea Bank')
@section('section', 'BRIN Research & Innovation')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Research Idea Bank</div>
        <h1 class="page-title">Ide penelitian</h1>
        <p class="text-muted-2 mb-0 small">Catat, kembangkan, dan ajukan gagasan penelitian Anda.</p>
    </div>
    <a href="{{ route('research.ideas.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Ide baru</a>
</div>

<div class="row g-3">
    @forelse($ideas as $idea)
        <div class="col-lg-6">
            <a href="{{ route('research.ideas.show', $idea) }}" class="card card-clean card-lift h-100 text-dark">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="badge text-bg-{{ $idea->status->badge() }}">{{ $idea->status->label() }}</span>
                        <span class="text-muted-2" style="font-size:.72rem;">{{ $idea->created_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="h5 fw-bold mt-3 mb-2">{{ $idea->title }}</h2>
                    <p class="text-muted-2 small mb-3">{{ Str::limit($idea->problem ?: $idea->background, 150) }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        @if($idea->field)<span class="badge badge-soft">{{ $idea->field }}</span>@endif
                        @if($idea->keywords)<span class="badge text-bg-light">{{ Str::limit($idea->keywords, 40) }}</span>@endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <span class="small text-muted-2"><i class="bi bi-person me-1"></i>{{ $idea->user->name }}</span>
                        <span class="small fw-semibold">Lihat detail <i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state"><i class="bi bi-lightbulb"></i><div class="fw-bold text-dark">Belum ada ide penelitian</div><div class="small mt-1">Mulai dari satu pertanyaan yang ingin Anda jawab.</div></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $ideas->links() }}</div>
@endsection
