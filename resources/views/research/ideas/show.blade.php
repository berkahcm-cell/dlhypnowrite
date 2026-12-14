@extends('layouts.app')

@section('title', $idea->title)
@section('page-heading', $idea->title)
@section('section', 'Research Idea Bank')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('research.ideas.index') }}">Ide penelitian</a></li><li class="breadcrumb-item active">Detail</li></ol>
</nav>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <span class="badge text-bg-{{ $idea->status->badge() }}">{{ $idea->status->label() }}</span>
                    <span class="text-muted-2 small">Dibuat {{ $idea->created_at->translatedFormat('d F Y') }}</span>
                </div>
                <h1 class="h2 fw-bold mb-2" style="letter-spacing:-.035em;">{{ $idea->title }}</h1>
                <div class="d-flex flex-wrap gap-3 small text-muted-2 mb-4">
                    <span><i class="bi bi-person me-1"></i>{{ $idea->user->name }}</span>
                    @if($idea->field)<span><i class="bi bi-tag me-1"></i>{{ $idea->field }}</span>@endif
                    @if($idea->keywords)<span><i class="bi bi-hash me-1"></i>{{ $idea->keywords }}</span>@endif
                </div>
                <div class="d-grid gap-4">
                    @foreach(['background' => 'Latar belakang', 'problem' => 'Identifikasi masalah', 'objective' => 'Tujuan', 'novelty' => 'Novelty'] as $field => $label)
                        @if($idea->{$field})
                            <div><div class="text-uppercase small fw-bold text-muted-2 mb-1" style="letter-spacing:.07em;">{{ $label }}</div><div class="prose">{!! nl2br(e($idea->{$field})) !!}</div></div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        @if($idea->review_notes || $idea->reviewer)
            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2"><i class="bi bi-chat-square-quote me-2 text-purple"></i>Catatan review</h2>
                    <div class="small text-muted-2">{{ $idea->review_notes ?: 'Tidak ada catatan.' }}</div>
                    @if($idea->reviewer)<div class="text-muted-2 mt-2" style="font-size:.72rem;">Direview oleh {{ $idea->reviewer->name }} · {{ $idea->reviewed_at?->translatedFormat('d M Y') }}</div>@endif
                </div>
            </div>
        @endif
    </div>
    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Alur ide</h2>
                <div class="timeline">
                    @foreach(['draft' => 'Draft', 'submitted' => 'Diajukan', 'reviewed' => 'Ditinjau', 'approved' => 'Disetujui', 'developed' => 'Dikembangkan'] as $key => $label)
                        @php($order = array_search($idea->status->value, array_keys(['draft' => 1, 'submitted' => 1, 'reviewed' => 1, 'approved' => 1, 'developed' => 1]), true))
                        @php($current = array_search($key, ['draft', 'submitted', 'reviewed', 'approved', 'developed'], true))
                        <div class="timeline-item {{ $current <= $order ? 'done' : '' }}"><div class="small fw-semibold">{{ $label }}</div></div>
                    @endforeach
                </div>
            </div>
        </div>
        @if(auth()->user()->isLecturer() || auth()->user()->isAdmin())
            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2">Review dosen</h2>
                    <p class="text-muted-2 small">Perbarui status dan berikan arahan pengembangan.</p>
                    <form method="POST" action="{{ route('research.ideas.review', $idea) }}">
                        @csrf
                        <div class="mb-2"><label class="form-label">Status</label><select class="form-select form-select-sm" name="status"><option value="reviewed">Ditinjau</option><option value="approved">Disetujui</option><option value="developed">Dikembangkan</option><option value="archived">Diarsipkan</option></select></div>
                        <div class="mb-2"><label class="form-label">Catatan</label><textarea name="review_notes" class="form-control form-control-sm" rows="4" placeholder="Arahan untuk mahasiswa…">{{ old('review_notes', $idea->review_notes) }}</textarea></div>
                        <button class="btn btn-brand btn-sm w-100">Simpan review</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
