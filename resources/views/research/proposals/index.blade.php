@extends('layouts.app')

@section('title', 'Proposal Penelitian')
@section('page-heading', 'Proposal penelitian')
@section('section', 'BRIN Research & Innovation')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Research proposal builder</div>
        <h1 class="page-title">Proposal penelitian</h1>
        <p class="text-muted-2 mb-0 small">Susun proposal bertahap, minta review dosen, lalu ajukan untuk disetujui.</p>
    </div>
    <a href="{{ route('research.proposals.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Proposal baru</a>
</div>

<div class="row g-3">
    @forelse($proposals as $proposal)
        @php($badge = match($proposal->status) {
            'draft' => 'secondary',
            'submitted' => 'info',
            'reviewed' => 'primary',
            'revision_requested' => 'warning',
            'approved' => 'success',
            default => 'light',
        })
        <div class="col-lg-6">
            <div class="card card-clean card-lift h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="badge text-bg-{{ $badge }}">{{ ucfirst(str_replace('_', ' ', $proposal->status)) }}</span>
                        <span class="text-muted-2" style="font-size:.72rem;">Diperbarui {{ $proposal->updated_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="h5 fw-bold mt-3 mb-2">{{ $proposal->title }}</h2>
                    <p class="text-muted-2 small mb-3">{{ Str::limit($proposal->abstract ?: 'Abstrak belum diisi.', 150) }}</p>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge badge-soft"><i class="bi bi-person me-1"></i>{{ $proposal->user->name }}</span>
                        @if($proposal->idea)<span class="badge text-bg-light"><i class="bi bi-lightbulb me-1"></i>{{ Str::limit($proposal->idea->title, 38) }}</span>@endif
                    </div>
                    <a href="{{ route('research.proposals.edit', $proposal) }}" class="btn btn-soft btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>Buka proposal
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state"><i class="bi bi-file-earmark-richtext"></i><div class="fw-bold text-dark">Belum ada proposal</div><div class="small mt-1">Mulai dari ide penelitian yang sudah Anda buat, atau buat proposal baru.</div></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $proposals->links() }}</div>
@endsection
