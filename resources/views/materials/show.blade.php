@extends('layouts.app')

@section('title', $material->title)
@section('page-heading', $material->title)
@section('section', 'Materi pembelajaran')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Mata kuliah</a></li>
        @if($material->classRoom)
            <li class="breadcrumb-item"><a href="{{ route('courses.show', $material->classRoom->course) }}">{{ $material->classRoom->course->name }}</a></li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($material->title, 36) }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <span class="badge badge-soft mb-2">{{ $material->category?->name ?? 'Materi' }}</span>
                        <span class="badge badge-gold mb-2">{{ strtoupper($material->type) }}</span>
                        <h1 class="h2 fw-bold mb-2" style="letter-spacing:-.035em;">{{ $material->title }}</h1>
                        <div class="text-muted-2 small">
                            <i class="bi bi-person me-1"></i>{{ $material->creator->name }}
                            <span class="mx-2">·</span>
                            <i class="bi bi-calendar3 me-1"></i>{{ $material->published_at?->translatedFormat('d F Y') }}
                            @if($material->estimated_minutes)<span class="mx-2">·</span><i class="bi bi-clock me-1"></i>{{ $material->estimated_minutes }} menit baca @endif
                        </div>
                    </div>
                    <span class="badge text-bg-success"><i class="bi bi-check2-circle me-1"></i>Selesai dibaca</span>
                </div>
                <hr>
                @if($material->file_path)
                    <div class="p-3 rounded-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background:#f8f7fc;">
                        <div class="small"><i class="bi bi-paperclip me-2 text-purple"></i>Lampiran materi tersedia untuk diunduh.</div>
                        <a href="{{ route('materials.download', $material) }}" class="btn btn-sm btn-outline-brand"><i class="bi bi-download me-1"></i>Unduh lampiran</a>
                    </div>
                @endif
                @if($material->content)
                    <div class="prose">{!! nl2br(e($material->content)) !!}</div>
                @elseif($material->external_url)
                    <div class="text-center py-5">
                        <i class="bi bi-box-arrow-up-right display-5 text-purple"></i>
                        <h2 class="h5 fw-bold mt-3">Materi tersedia di sumber eksternal</h2>
                        <p class="text-muted-2 small">Tautan dibuka di tab baru. Pastikan Anda terhubung ke internet.</p>
                        <a href="{{ $material->external_url }}" target="_blank" rel="noopener" class="btn btn-brand">Buka sumber <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                    </div>
                @else
                    <div class="empty-state py-5"><i class="bi bi-file-earmark"></i>Konten materi belum tersedia.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Progres membaca</h2>
                <div class="d-flex justify-content-between small mb-1"><span class="text-muted-2">Status</span><span class="fw-bold text-success">100%</span></div>
                <div class="progress" style="height:8px;"><div class="progress-bar bg-success" style="width:100%"></div></div>
                <div class="text-muted-2 small mt-3"><i class="bi bi-cloud-check me-1"></i>Progres tersimpan di server.</div>
            </div>
        </div>
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Konteks kelas</h2>
                <div class="small d-grid gap-2">
                    <div><i class="bi bi-journal-bookmark me-2 text-purple"></i>{{ $material->classRoom?->course?->name ?? 'Materi umum' }}</div>
                    <div><i class="bi bi-people me-2 text-purple"></i>{{ $material->classRoom?->name ?? 'Tanpa kelas' }}</div>
                    <div><i class="bi bi-person-badge me-2 text-purple"></i>{{ $material->creator->name }}</div>
                </div>
            </div>
        </div>
        <div class="audio-tile">
            <small class="text-uppercase fw-bold" style="letter-spacing:.08em;">Sebelum menulis</small>
            <h2 class="h5 fw-bold mt-1">Ambil jeda tiga menit.</h2>
            <p class="small mb-3" style="color:#ddd6fe;">Tarik napas, catat lima detail di sekitar, lalu pilih satu yang paling menarik.</p>
            <a href="{{ route('courses.index') }}" class="btn btn-sm btn-light rounded-pill fw-bold">Kembali ke kelas</a>
        </div>
    </div>
</div>
@endsection
