@extends('layouts.app')

@section('title', 'Refleksi')
@section('page-heading', 'Refleksi pembelajaran')
@section('section', 'Refleksi & kesiapan belajar')

@section('content')
<div class="row g-4">
    <div class="col-xl-5">
        <div class="card card-clean">
            <div class="card-body p-4">
                <div class="section-kicker mb-1">Refleksi baru</div>
                <h1 class="h4 fw-bold mb-1">Apa yang Anda pelajari hari ini?</h1>
                <p class="text-muted-2 small mb-3">Refleksi bersifat privat secara default. Dosen hanya dapat membaca dalam konteks akademik.</p>
                <form method="POST" action="{{ route('reflections.store') }}">
                    @csrf
                    <input type="hidden" name="is_private" value="1">
                    <div class="mb-3">
                        <label class="form-label" for="prompt">Pertanyaan / fokus refleksi</label>
                        <input class="form-control" id="prompt" name="prompt" placeholder="Contoh: Apa yang membantu saya tetap fokus?" value="{{ old('prompt') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="body">Catatan</label>
                        <textarea class="form-control" id="body" name="body" rows="7" placeholder="Tulis pengalaman, kesulitan, dan langkah berikutnya…" data-autosave="reflection-{{ auth()->id() }}" required>{{ old('body') }}</textarea>
                        <div class="text-muted-2 mt-1" style="font-size:.72rem;" data-autosave-status="reflection-{{ auth()->id() }}">Draft lokal tersimpan otomatis.</div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="class_id">Kelas</label>
                            <select class="form-select" id="class_id" name="class_id">
                                <option value="">Refleksi umum</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="mood">Suasana</label>
                            <select class="form-select" id="mood" name="mood">
                                <option value="tenang">Tenang</option>
                                <option value="fokus">Fokus</option>
                                <option value="lelah">Lelah</option>
                                <option value="cemas">Cemas</option>
                                <option value="bersemangat">Bersemangat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="concentration_score">Evaluasi konsentrasi (1–5)</label>
                        <input type="range" class="form-range" min="1" max="5" step="1" id="concentration_score" name="concentration_score" value="3">
                    </div>
                    <button class="btn btn-brand w-100"><i class="bi bi-journal-check me-1"></i>Simpan refleksi</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div><h2 class="h6 fw-bold mb-0">Riwayat refleksi</h2><div class="text-muted-2" style="font-size:.74rem;">{{ $reflections->total() }} catatan</div></div>
            <span class="badge badge-soft"><i class="bi bi-lock me-1"></i>Privat</span>
        </div>
        @forelse($reflections as $reflection)
            <div class="card card-clean mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <div class="fw-semibold small">{{ $reflection->prompt ?: 'Refleksi pembelajaran' }}</div>
                        <div class="text-muted-2" style="font-size:.72rem;">{{ $reflection->created_at->translatedFormat('d M Y, H:i') }}</div>
                    </div>
                    <div class="small text-muted-2">{{ $reflection->body }}</div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @if($reflection->classRoom)<span class="badge badge-soft">{{ $reflection->classRoom->course->name }}</span>@endif
                        @if($reflection->mood)<span class="badge badge-gold">Suasana: {{ $reflection->mood }}</span>@endif
                        @if($reflection->concentration_score)<span class="badge text-bg-light">Konsentrasi {{ $reflection->concentration_score }}/5</span>@endif
                        @if(!auth()->user()->isStudent())<span class="badge text-bg-light">{{ $reflection->user->name }}</span>@endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card card-clean empty-state"><i class="bi bi-journal-text"></i><div class="fw-bold text-dark">Belum ada refleksi</div><div class="small mt-1">Mulai dengan satu pertanyaan sederhana tentang proses belajar Anda.</div></div>
        @endforelse
        <div>{{ $reflections->links() }}</div>
    </div>
</div>
@endsection
