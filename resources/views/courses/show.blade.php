@extends('layouts.app')

@section('title', $course->name)
@section('page-heading', $course->name)
@section('section', 'Mata kuliah · '.$course->code)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Mata kuliah</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $course->name }}</li>
    </ol>
</nav>

<div class="card card-clean mb-4 overflow-hidden">
    <div class="card-body p-4 p-lg-5" style="background:linear-gradient(135deg,#faf8ff,#ede9fe);">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge badge-gold mb-2">{{ $course->code }} · Semester {{ $course->semester }} · {{ $course->credits }} SKS</span>
                <h1 class="fw-bold mb-2" style="letter-spacing:-.04em;">{{ $course->name }}</h1>
                <p class="text-muted-2 mb-3">{{ $course->description }}</p>
                <div class="d-flex flex-wrap gap-3 small text-muted-2">
                    <span><i class="bi bi-person-badge me-1 text-purple"></i>{{ $course->lecturer->name }}</span>
                    <span><i class="bi bi-people me-1 text-purple"></i>{{ $classes->sum('students_count') }} mahasiswa</span>
                    <span><i class="bi bi-easel me-1 text-purple"></i>{{ $classes->count() }} kelas</span>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="brand-mark mx-lg-auto" style="width:84px;height:84px;border-radius:24px;font-size:2.1rem;">d<span>w</span></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div><h2 class="h6 fw-bold mb-0">Materi pembelajaran</h2><div class="text-muted-2" style="font-size:.74rem;">Baca materi dan lanjutkan progres Anda</div></div>
                    <i class="bi bi-book text-purple fs-5"></i>
                </div>
                @forelse($materials as $material)
                    <a href="{{ route('materials.show', $material) }}" class="list-item text-dark">
                        <span class="mini-icon"><i class="bi bi-{{ $material->type === 'video' ? 'play-btn' : ($material->type === 'audio' ? 'soundwave' : 'file-earmark-text') }}"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small">{{ $material->title }}</div>
                            <div class="text-muted-2" style="font-size:.73rem;">{{ $material->category?->name ?? 'Materi' }} · {{ $material->estimated_minutes ? $material->estimated_minutes.' menit' : 'Baca' }}</div>
                        </div>
                        <span class="badge badge-soft align-self-center">{{ $material->type }}</span>
                        <i class="bi bi-chevron-right text-muted-2"></i>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-book"></i>Belum ada materi yang diterbitkan.</div>
                @endforelse
            </div>
        </div>

        <div class="card card-clean mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div><h2 class="h6 fw-bold mb-0">Tugas menulis</h2><div class="text-muted-2" style="font-size:.74rem;">Deadline dan status pengumpulan</div></div>
                    <i class="bi bi-pencil-square text-purple fs-5"></i>
                </div>
                @forelse($assignments as $assignment)
                    <a href="{{ route('assignments.show', $assignment) }}" class="list-item text-dark">
                        <span class="mini-icon"><i class="bi bi-pencil"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small">{{ $assignment->title }}</div>
                            <div class="text-muted-2" style="font-size:.73rem;">{{ $assignment->classRoom->name }} · {{ $assignment->due_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                        @if($assignment->due_at->isPast())
                            <span class="badge text-bg-secondary align-self-center">Lewat</span>
                        @else
                            <span class="badge badge-gold align-self-center">{{ $assignment->due_at->diffForHumans() }}</span>
                        @endif
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-pencil-square"></i>Belum ada tugas.</div>
                @endforelse
            </div>
        </div>

        <div class="card card-clean">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div><h2 class="h6 fw-bold mb-0">Diskusi kelas</h2><div class="text-muted-2" style="font-size:.74rem;">Berbagi gagasan dan saling memberi umpan balik</div></div>
                    <i class="bi bi-chat-dots text-purple fs-5"></i>
                </div>
                @forelse($topics as $topic)
                    <a href="{{ route('discussions.show', $topic) }}" class="list-item text-dark">
                        <x-user-avatar :user="$topic->author" />
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small">{{ $topic->title }}</div>
                            <div class="text-muted-2" style="font-size:.73rem;">{{ $topic->author->name }} · {{ $topic->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="badge badge-soft align-self-center">{{ $topic->posts_count }} balasan</span>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-chat-dots"></i>Belum ada diskusi. Mulai percakapan pertama.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-3">Kelas</h2>
                @foreach($classes as $class)
                    <div class="p-3 rounded-3 mb-2" style="background:#f8f7fc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><div class="fw-bold small">{{ $class->name }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $class->schedule ?: 'Jadwal menyusul' }}</div></div>
                            <span class="badge badge-soft">{{ $class->students_count }} mhs</span>
                        </div>
                        @if($class->room)<div class="text-muted-2 mt-2" style="font-size:.72rem;"><i class="bi bi-geo-alt me-1"></i>{{ $class->room }}</div>@endif
                        @if(auth()->user()->isLecturer() || auth()->user()->isAdmin())
                            <a href="{{ route('classes.students.index', $class) }}" class="btn btn-soft btn-sm w-100 mt-2"><i class="bi bi-people me-1"></i>Kelola mahasiswa</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card card-clean">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-1">Mulai diskusi</h2>
                <p class="text-muted-2 small mb-3">Pilih kelas dan ajukan pertanyaan atau gagasan.</p>
                @if($classes->isNotEmpty())
                    <form method="POST" action="{{ route('discussions.store') }}">
                        @csrf
                        <div class="mb-2"><select name="class_id" class="form-select form-select-sm" required>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach</select></div>
                        <div class="mb-2"><input name="title" class="form-control form-control-sm" placeholder="Judul topik" required maxlength="180"></div>
                        <div class="mb-2"><textarea name="body" class="form-control form-control-sm" rows="3" placeholder="Tulis gagasan Anda…" required></textarea></div>
                        <button class="btn btn-brand btn-sm w-100">Kirim topik <i class="bi bi-send ms-1"></i></button>
                    </form>
                @else
                    <div class="text-muted-2 small">Belum ada kelas.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
