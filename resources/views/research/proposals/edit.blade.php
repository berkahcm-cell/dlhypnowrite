@extends('layouts.app')

@section('title', $proposal->title)
@section('page-heading', 'Proposal penelitian')
@section('section', 'Research proposal builder')

@section('content')
@php
    $isOwner = auth()->id() === $proposal->user_id;
    $badge = match($proposal->status) {
        'draft' => 'secondary',
        'submitted' => 'info',
        'reviewed' => 'primary',
        'revision_requested' => 'warning',
        'approved' => 'success',
        default => 'light',
    };
    $sections = $proposal->sections->keyBy('key');
@endphp
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('research.proposals.index') }}">Proposal penelitian</a></li>
        <li class="breadcrumb-item active">{{ Str::limit($proposal->title, 42) }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <span class="badge text-bg-{{ $badge }}">{{ ucfirst(str_replace('_', ' ', $proposal->status)) }}</span>
                        @if($proposal->idea)<span class="badge badge-soft ms-1">{{ Str::limit($proposal->idea->title, 40) }}</span>@endif
                    </div>
                    <span class="text-muted-2 small"><i class="bi bi-person me-1"></i>{{ $proposal->user->name }}</span>
                </div>
                <form method="POST" action="{{ route('research.proposals.update', $proposal) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul proposal *</label>
                        <input class="form-control" id="title" name="title" value="{{ old('title', $proposal->title) }}" required maxlength="255">
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="abstract">Abstrak</label>
                        <textarea class="form-control" id="abstract" name="abstract" rows="5" data-autosave="proposal-{{ $proposal->id }}-abstract">{{ old('abstract', $proposal->abstract) }}</textarea>
                        <div class="text-muted-2 mt-1" style="font-size:.72rem;" data-autosave-status="proposal-{{ $proposal->id }}-abstract">Draft lokal tersimpan otomatis.</div>
                    </div>
                    <hr>
                    <div class="section-kicker mb-3">Isi proposal</div>
                    @foreach($sectionTitles as $key => $sectionTitle)
                        @continue($key === 'abstract')
                        <div class="mb-4">
                            <label class="form-label" for="section-{{ $key }}">{{ $loop->iteration + 1 }}. {{ $sectionTitle }}</label>
                            <textarea class="form-control" id="section-{{ $key }}" name="sections[{{ $key }}]" rows="{{ in_array($key, ['methodology', 'literature_review', 'background'], true) ? 7 : 4 }}" data-autosave="proposal-{{ $proposal->id }}-{{ $key }}">{{ old('sections.'.$key, $sections->get($key)?->content) }}</textarea>
                            <div class="text-muted-2 mt-1" style="font-size:.72rem;" data-autosave-status="proposal-{{ $proposal->id }}-{{ $key }}">Draft lokal tersimpan otomatis.</div>
                        </div>
                    @endforeach
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3">
                        <span class="text-muted-2" style="font-size:.73rem;"><i class="bi bi-shield-check me-1"></i>Proposal disimpan sebagai draft hingga diajukan.</span>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-soft" name="action" value="save"><i class="bi bi-save me-1"></i>Simpan draft</button>
                            @if($isOwner && in_array($proposal->status, ['draft', 'revision_requested'], true))
                                <button class="btn btn-brand" name="action" value="submit"><i class="bi bi-send me-1"></i>Ajukan untuk review</button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Status proposal</h2>
                <div class="d-grid gap-2 small">
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Status</span><span class="badge text-bg-{{ $badge }}">{{ ucfirst(str_replace('_', ' ', $proposal->status)) }}</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Diajukan</span><span class="fw-semibold">{{ $proposal->submitted_at?->translatedFormat('d M Y') ?? '—' }}</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Direview</span><span class="fw-semibold">{{ $proposal->reviewed_at?->translatedFormat('d M Y') ?? '—' }}</span></div>
                </div>
                @if($proposal->review_notes)
                    <hr>
                    <div class="fw-bold small mb-1">Catatan review</div>
                    <div class="small text-muted-2">{{ $proposal->review_notes }}</div>
                @endif
                <hr>
                <div class="d-grid gap-2">
                    <a href="{{ route('research.proposals.export', [$proposal, 'pdf']) }}" class="btn btn-soft btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF</a>
                    <a href="{{ route('research.proposals.export', [$proposal, 'docx']) }}" class="btn btn-soft btn-sm"><i class="bi bi-file-earmark-word me-1"></i>Unduh DOCX</a>
                </div>
            </div>
        </div>

        @if(auth()->user()->isLecturer() || auth()->user()->isAdmin())
            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2">Review dosen</h2>
                    <p class="text-muted-2 small">Beri keputusan dan catatan untuk mahasiswa.</p>
                    <form method="POST" action="{{ route('research.proposals.review', $proposal) }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label" for="review-status">Status</label>
                            <select class="form-select form-select-sm" id="review-status" name="status">
                                <option value="reviewed">Ditinjau</option>
                                <option value="approved">Disetujui</option>
                                <option value="revision_requested">Minta revisi</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" for="review-notes">Catatan</label>
                            <textarea class="form-control form-control-sm" id="review-notes" name="review_notes" rows="4">{{ old('review_notes', $proposal->review_notes) }}</textarea>
                        </div>
                        <button class="btn btn-brand btn-sm w-100">Simpan review</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
