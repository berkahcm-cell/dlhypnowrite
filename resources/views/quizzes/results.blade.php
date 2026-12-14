@extends('layouts.app')

@section('title', 'Hasil Quiz: '.$quiz->title)
@section('page-heading', 'Rekap hasil quiz')
@section('section', 'Quiz · '.$quiz->classRoom->course->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('quizzes.index') }}">Quiz</a></li>
        <li class="breadcrumb-item"><a href="{{ route('quizzes.show', $quiz) }}">{{ Str::limit($quiz->title, 38) }}</a></li>
        <li class="breadcrumb-item active">Rekap hasil</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Quiz & evaluation</div>
        <h1 class="page-title">{{ $quiz->title }}</h1>
        <p class="text-muted-2 mb-0 small">{{ $quiz->classRoom->course->name }} · {{ $quiz->classRoom->name }} · {{ $attempts->count() }} percobaan selesai</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('quizzes.results.export', [$quiz, 'pdf']) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
        <a href="{{ route('quizzes.results.export', [$quiz, 'xlsx']) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a href="{{ route('quizzes.results.export', [$quiz, 'csv']) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="card card-clean stat-card"><span class="stat-icon tone-purple"><i class="bi bi-people"></i></span><div class="stat-value mt-3">{{ $attempts->pluck('user_id')->unique()->count() }}</div><div class="stat-label">Mahasiswa mengerjakan</div></div></div>
    <div class="col-6 col-xl-3"><div class="card card-clean stat-card"><span class="stat-icon tone-violet"><i class="bi bi-arrow-repeat"></i></span><div class="stat-value mt-3">{{ $attempts->count() }}</div><div class="stat-label">Total percobaan</div></div></div>
    <div class="col-6 col-xl-3"><div class="card card-clean stat-card"><span class="stat-icon tone-gold"><i class="bi bi-bar-chart"></i></span><div class="stat-value mt-3">{{ number_format((float) $attempts->avg('score'), 2, ',', '.') }}</div><div class="stat-label">Rata-rata nilai</div></div></div>
    <div class="col-6 col-xl-3"><div class="card card-clean stat-card"><span class="stat-icon tone-emerald"><i class="bi bi-trophy"></i></span><div class="stat-value mt-3">{{ number_format((float) $attempts->max('score'), 2, ',', '.') }}</div><div class="stat-label">Nilai tertinggi</div></div></div>
</div>

<div class="card card-clean data-card mb-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Mahasiswa</th><th>NIM</th><th>Percobaan</th><th>Nilai</th><th>Maksimal</th><th>Persentase</th><th>Dikumpulkan</th><th></th></tr></thead>
            <tbody>
            @forelse($attempts as $attempt)
                <tr>
                    <td class="small fw-semibold">{{ $attempt->student?->name }}</td>
                    <td class="small text-muted-2">{{ $attempt->student?->identifier ?: '—' }}</td>
                    <td><span class="badge badge-soft">{{ $attempt->attempt_number }}</span></td>
                    <td class="fw-bold">{{ rtrim(rtrim(number_format((float) $attempt->score, 2, ',', '.'), '0'), ',') }}</td>
                    <td class="text-muted-2">{{ rtrim(rtrim(number_format((float) $attempt->max_score, 2, ',', '.'), '0'), ',') }}</td>
                    <td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:6px; min-width:70px;"><div class="progress-bar" style="width:{{ $attempt->percentage() }}%; background:#6d28d9;"></div></div><span class="small">{{ $attempt->percentage() }}%</span></div></td>
                    <td class="small text-muted-2">{{ $attempt->submitted_at?->translatedFormat('d M Y, H:i') }}</td>
                    <td class="text-end"><a href="{{ route('quizzes.result', [$quiz, $attempt]) }}" class="btn btn-sm btn-soft">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8"><div class="empty-state py-4"><i class="bi bi-inbox"></i>Belum ada mahasiswa yang menyelesaikan quiz ini.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('reports.partials.sections', ['sections' => $sections])
@endsection
