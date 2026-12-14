@extends('layouts.app')

@php($user = auth()->user())
@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')
@section('section', $user->isStudent() ? 'Ruang belajar mahasiswa' : 'Ruang kerja dosen')

@section('content')
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">{{ now()->hour < 11 ? 'Selamat pagi' : (now()->hour < 15 ? 'Selamat siang' : (now()->hour < 19 ? 'Selamat sore' : 'Selamat malam')) }}</div>
        <h1 class="page-title">{{ Str::before($user->name, ',') }} <span class="text-muted-2 fw-normal" style="font-size:.6em;">· {{ $user->role->label() }}</span></h1>
        <p class="text-muted-2 mb-0 small">{{ $user->isStudent() ? 'Lanjutkan proses belajar, satu langkah kecil hari ini.' : 'Pantau pembelajaran, penelitian, dan karya mahasiswa dari satu tempat.' }}</p>
    </div>
    <div class="d-flex gap-2">
        @if($user->isStudent())
            <a href="{{ route('courses.index') }}" class="btn btn-brand btn-sm"><i class="bi bi-journal-bookmark me-1"></i> Mata kuliah</a>
            <a href="{{ route('reflections.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-pencil me-1"></i> Refleksi</a>
        @else
            <a href="/admin" class="btn btn-brand btn-sm"><i class="bi bi-speedometer2 me-1"></i> Panel admin</a>
            <a href="{{ route('courses.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-journal-bookmark me-1"></i> Kelola kelas</a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach($stats as $stat)
        <div class="col-6 col-xl-3">
            <div class="card card-clean stat-card">
                <div class="d-flex items-center justify-content-between">
                    <span class="stat-icon tone-{{ $stat['tone'] }}"><i class="bi bi-{{ $stat['icon'] }}"></i></span>
                </div>
                <div class="stat-value mt-3">{{ number_format($stat['value'], 0, ',', '.') }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0">{{ $user->isStudent() ? 'Tenggat terdekat' : 'Tugas & tenggat kelas' }}</h2>
                        <div class="text-muted-2" style="font-size:.74rem;">Urut berdasarkan batas waktu</div>
                    </div>
                    <i class="bi bi-calendar3 text-purple fs-5"></i>
                </div>
                @forelse($upcoming as $assignment)
                    @php($submission = ($submissionMap ?? collect())->get($assignment->id))
                    <a href="{{ route('assignments.show', $assignment) }}" class="list-item text-dark">
                        <span class="mini-icon"><i class="bi bi-pencil-square"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $assignment->title }}</div>
                            <div class="text-muted-2" style="font-size:.73rem;">{{ $assignment->classRoom->course->name }} · {{ $assignment->classRoom->name }}</div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="small fw-semibold {{ $assignment->due_at->isPast() ? 'text-danger' : 'text-dark' }}">{{ $assignment->due_at->translatedFormat('d M, H:i') }}</div>
                            @if($user->isStudent())
                                @if($submission?->status === \App\Enums\SubmissionStatus::Graded)
                                    <span class="badge text-bg-success" style="font-size:.62rem;">Dinilai</span>
                                @elseif($submission)
                                    <span class="badge text-bg-info" style="font-size:.62rem;">Terkumpul</span>
                                @elseif($assignment->due_at->isPast())
                                    <span class="badge text-bg-danger" style="font-size:.62rem;">Terlewat</span>
                                @else
                                    <span class="badge badge-gold" style="font-size:.62rem;">Belum</span>
                                @endif
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-check2-circle"></i>Tidak ada tugas dengan tenggat waktu.</div>
                @endforelse
            </div>
        </div>

        <div class="card card-clean">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0">{{ $user->isStudent() ? 'Aktivitas pengumpulan' : 'Pengumpulan terbaru' }}</h2>
                        <div class="text-muted-2" style="font-size:.74rem;">{{ $user->isStudent() ? 'Status tugas dan umpan balik' : 'Tugas yang menunggu perhatian Anda' }}</div>
                    </div>
                    <i class="bi bi-inbox text-purple fs-5"></i>
                </div>
                @forelse($recentSubmissions as $submission)
                    <div class="list-item">
                        <x-user-avatar :user="$user->isStudent() ? $user : $submission->student" />
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $submission->assignment->title }}</div>
                            <div class="text-muted-2" style="font-size:.73rem;">
                                @if($user->isStudent())
                                    {{ $submission->assignment->classRoom->course->name }}
                                @else
                                    {{ $submission->student->name }} · {{ $submission->submitted_at?->translatedFormat('d M H:i') }}
                                @endif
                            </div>
                        </div>
                        <span class="badge text-bg-{{ $submission->status->badge() }} align-self-center">{{ $submission->status->label() }}</span>
                        <a href="{{ route('assignments.show', $submission->assignment) }}" class="btn btn-sm btn-soft flex-shrink-0">{{ $user->isStudent() ? 'Lihat' : 'Nilai' }}</a>
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-inbox"></i>Belum ada pengumpulan.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Materi terbaru</h2>
                    <a href="{{ route('courses.index') }}" class="small fw-semibold">Semua</a>
                </div>
                @forelse($recentMaterials as $material)
                    <a href="{{ route('materials.show', $material) }}" class="list-item text-dark">
                        <span class="mini-icon"><i class="bi bi-file-earmark-text"></i></span>
                        <div class="flex-grow-1 min-w-0"><div class="fw-semibold small text-truncate">{{ $material->title }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $material->classRoom?->course?->name ?? 'Materi umum' }}</div></div>
                        <i class="bi bi-arrow-up-right text-muted-2"></i>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-book"></i>Belum ada materi.</div>
                @endforelse
            </div>
        </div>

        @if($user->isStudent())
            <div class="card card-clean mb-4">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0">Umpan balik dosen</h2>
                        <i class="bi bi-chat-quote text-purple"></i>
                    </div>
                    @forelse($feedback ?? [] as $item)
                        <div class="p-3 rounded-3 mb-2" style="background:#f8f7fc;">
                            <div class="d-flex justify-content-between"><span class="fw-semibold small">{{ Str::limit($item->assignment->title, 38) }}</span><span class="badge text-bg-success">{{ $item->score }}</span></div>
                            <div class="text-muted-2 small mt-1">{{ Str::limit($item->feedback, 140) }}</div>
                        </div>
                    @empty
                        <div class="text-muted-2 small">Umpan balik akan muncul setelah dosen menilai tugas Anda.</div>
                    @endforelse
                </div>
            </div>
        @else
            <div class="card card-clean mb-4">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0">Aktivitas penelitian</h2>
                        <i class="bi bi-lightbulb text-purple"></i>
                    </div>
                    @forelse($ideas as $idea)
                        <a href="{{ route('research.ideas.show', $idea) }}" class="list-item text-dark">
                            <span class="mini-icon"><i class="bi bi-lightbulb"></i></span>
                            <div class="flex-grow-1 min-w-0"><div class="fw-semibold small text-truncate">{{ $idea->title }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $idea->user->name }}</div></div>
                            <span class="badge text-bg-{{ $idea->status->badge() }} align-self-center" style="font-size:.62rem;">{{ $idea->status->label() }}</span>
                        </a>
                    @empty
                        <div class="empty-state py-4"><i class="bi bi-lightbulb"></i>Belum ada ide penelitian.</div>
                    @endforelse
                </div>
            </div>
        @endif

        <div class="audio-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-uppercase fw-bold" style="letter-spacing:.08em;">Hypno-Literacy</small>
                    <h2 class="h5 fw-bold mt-1 mb-1">Siapkan pikiran sebelum menulis.</h2>
                    <small>Audio relaksasi, fokus, dan persiapan menulis.</small>
                </div>
                <i class="bi bi-soundwave fs-3" style="color:#f4d77a;"></i>
            </div>
            <div class="d-flex align-items-center gap-2 mt-3 position-relative" style="z-index:1;">
                <a href="{{ route('courses.index') }}" class="btn btn-sm btn-light fw-bold rounded-pill px-3">Jelajahi materi <i class="bi bi-arrow-right"></i></a>
                <span class="small" style="color:#c4b5fd;">Opsional & edukatif</span>
            </div>
        </div>
    </div>
</div>

@if($user->isLecturer() && $students->isNotEmpty())
    <div class="card card-clean mt-4">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div><h2 class="h6 fw-bold mb-0">Mahasiswa di kelas Anda</h2><div class="text-muted-2" style="font-size:.74rem;">Ringkasan peserta aktif</div></div>
                <a href="{{ route('courses.index') }}" class="small fw-semibold">Lihat kelas</a>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($students as $student)
                    <div class="d-flex align-items-center gap-2 border rounded-pill px-2 py-1">
                        <x-user-avatar :user="$student" :size="28" />
                        <span class="small fw-semibold">{{ $student->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection
