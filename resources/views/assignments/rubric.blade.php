@extends('layouts.app')

@section('title', 'Rubrik — '.$assignment->title)
@section('page-heading', 'Rubrik penilaian')
@section('section', 'Tugas · '.$assignment->classRoom->course->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('courses.show', $assignment->classRoom->course) }}">{{ $assignment->classRoom->course->name }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('assignments.show', $assignment) }}">{{ Str::limit($assignment->title, 36) }}</a></li>
        <li class="breadcrumb-item active">Rubrik</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <div class="section-kicker mb-1">Rubrik penilaian</div>
                        <h1 class="h4 fw-bold mb-1">{{ $assignment->title }}</h1>
                        <p class="text-muted-2 small mb-0">{{ $assignment->classRoom->name }} · nilai maksimal {{ rtrim(rtrim($assignment->max_score, '0'), '.') }}</p>
                    </div>
                    <div class="text-end">
                        <div class="text-muted-2" style="font-size:.7rem; text-transform:uppercase; letter-spacing:.07em; font-weight:700;">Total bobot</div>
                        <div class="fs-4 fw-bold {{ $totalWeight === 100 ? 'text-success' : 'text-warning' }}">{{ $totalWeight }}%</div>
                    </div>
                </div>
                <div class="progress mb-2" style="height:9px;">
                    <div class="progress-bar {{ $totalWeight === 100 ? 'bg-success' : 'bg-warning' }}" style="width:{{ min(100, $totalWeight) }}%;"></div>
                </div>
                @if($totalWeight !== 100)
                    <div class="alert alert-warning border-0 rounded-3 small mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>Total bobot harus tepat 100% agar rubrik dapat digunakan saat penilaian. Sisa bobot: {{ max(0, 100 - $totalWeight) }}%.
                    </div>
                @else
                    <div class="alert alert-success border-0 rounded-3 small mb-0">
                        <i class="bi bi-check-circle me-1"></i>Rubrik siap digunakan. Saat menilai, dosen mengisi skor 0–100 untuk setiap kriteria dan nilai akhir dihitung otomatis.
                    </div>
                @endif
            </div>
        </div>

        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Kriteria</h2>
                @forelse($criteria as $criterion)
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-2" style="background:#f8f7fc;">
                        <span class="stat-icon tone-purple flex-shrink-0" style="width:38px;height:38px;">{{ $loop->iteration }}</span>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <div class="fw-semibold small">{{ $criterion->name }}</div>
                                <span class="badge badge-soft">{{ $criterion->weight }}%</span>
                            </div>
                            @if($criterion->description)<div class="text-muted-2 small mt-1">{{ $criterion->description }}</div>@endif
                        </div>
                        <form method="POST" action="{{ route('assignments.rubric.destroy', [$assignment, $criterion]) }}" data-confirm="Hapus kriteria {{ $criterion->name }}?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Hapus kriteria"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-list-check"></i>Belum ada kriteria. Tambahkan minimal satu kriteria dengan total bobot 100%.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2">Tambah kriteria</h2>
                <p class="text-muted-2 small">Bobot setiap kriteria dalam persen. Total seluruh kriteria harus 100%.</p>
                <form method="POST" action="{{ route('assignments.rubric.store', $assignment) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama kriteria *</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Orisinalitas" required maxlength="120">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="weight">Bobot (%) *</label>
                        <input type="number" class="form-control" id="weight" name="weight" value="{{ old('weight') }}" min="1" max="{{ max(1, 100 - $totalWeight) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Indikator penilaian…">{{ old('description') }}</textarea>
                    </div>
                    <button class="btn btn-brand w-100" @if($totalWeight >= 100) disabled @endif><i class="bi bi-plus-lg me-1"></i>Tambah kriteria</button>
                </form>
            </div>
        </div>
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2">Cara penilaian</h2>
                <ul class="small text-muted-2 ps-3 mb-0 d-grid gap-2">
                    <li>Skor setiap kriteria menggunakan skala 0–100.</li>
                    <li>Nilai akhir = Σ (skor kriteria × bobot / 100).</li>
                    <li>Rincian skor ditampilkan kepada mahasiswa bersama umpan balik.</li>
                    <li>Jika rubrik belum lengkap, dosen tetap dapat menilai dengan skor tunggal.</li>
                </ul>
                <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-soft btn-sm mt-3"><i class="bi bi-arrow-left me-1"></i>Kembali ke tugas</a>
            </div>
        </div>
    </div>
</div>
@endsection
