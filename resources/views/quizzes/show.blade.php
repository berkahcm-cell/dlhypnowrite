@extends('layouts.app')

@section('title', $quiz->title)
@section('page-heading', $quiz->title)
@section('section', 'Quiz · '.$quiz->classRoom->course->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('quizzes.index') }}">Quiz</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($quiz->title, 46) }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean mb-4" style="background:linear-gradient(135deg,#faf8ff,#ede9fe);">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <span class="badge badge-gold">{{ $quiz->typeLabel() }}</span>
                    <span class="text-muted-2 small"><i class="bi bi-journal me-1"></i>{{ $quiz->classRoom->name }}</span>
                </div>
                <h1 class="h2 fw-bold mb-2" style="letter-spacing:-.035em;">{{ $quiz->title }}</h1>
                <p class="text-muted-2 mb-4">{{ $quiz->description ?: 'Tidak ada deskripsi quiz.' }}</p>
                <div class="d-flex flex-wrap gap-4 small text-muted-2">
                    <span><i class="bi bi-patch-question me-1 text-purple"></i>{{ $quiz->questions_count }} soal</span>
                    <span><i class="bi bi-clock me-1 text-purple"></i>{{ $quiz->duration_minutes ? $quiz->duration_minutes.' menit' : 'Tanpa timer' }}</span>
                    <span><i class="bi bi-arrow-repeat me-1 text-purple"></i>Maksimal {{ $quiz->max_attempts }} percobaan</span>
                    @if($quiz->ends_at)<span><i class="bi bi-calendar-x me-1 text-purple"></i>Berakhir {{ $quiz->ends_at->translatedFormat('d M Y, H:i') }}</span>@endif
                </div>
            </div>
        </div>

        @if(auth()->user()->isStudent())
            <div class="card card-clean mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h2 class="h6 fw-bold mb-1">{{ $activeAttempt ? 'Pengerjaan sedang berlangsung' : 'Siap mengerjakan?' }}</h2>
                            <p class="text-muted-2 small mb-0">
                                @if($activeAttempt)
                                    Lanjutkan percobaan Anda. Timer tetap berjalan.
                                @elseif($attemptsUsed >= $quiz->max_attempts)
                                    Anda telah menggunakan seluruh percobaan yang tersedia.
                                @elseif(! $quiz->isAvailable())
                                    Quiz belum tersedia atau sudah melewati batas waktu.
                                @else
                                    Jawaban akan dinilai otomatis setelah Anda mengumpulkan.
                                @endif
                            </p>
                        </div>
                        @if($activeAttempt)
                            <a href="{{ route('quizzes.take', [$quiz, $activeAttempt]) }}" class="btn btn-brand"><i class="bi bi-play-fill me-1"></i>Lanjutkan</a>
                        @elseif($attemptsUsed < $quiz->max_attempts && $quiz->isAvailable())
                            <form method="POST" action="{{ route('quizzes.start', $quiz) }}">
                                @csrf
                                <button class="btn btn-brand"><i class="bi bi-play-fill me-1"></i>Mulai quiz</button>
                            </form>
                        @endif
                    </div>
                    @if($bestScore !== null)
                        <hr>
                        <div class="small text-muted-2"><i class="bi bi-trophy me-1 text-gold"></i>Nilai terbaik Anda: <strong class="text-dark">{{ rtrim(rtrim(number_format((float) $bestScore, 2, ',', '.'), '0'), ',') }}</strong></div>
                    @endif
                </div>
            </div>

            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3">Riwayat percobaan</h2>
                    @forelse($attempts as $attempt)
                        <div class="list-item">
                            <span class="mini-icon"><i class="bi bi-{{ $attempt->status === 'submitted' ? 'check2' : 'hourglass-split' }}"></i></span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">Percobaan {{ $attempt->attempt_number }}</div>
                                <div class="text-muted-2" style="font-size:.72rem;">{{ $attempt->status === 'submitted' ? 'Dikumpulkan '.$attempt->submitted_at?->translatedFormat('d M Y, H:i') : 'Sedang dikerjakan' }}</div>
                            </div>
                            @if($attempt->status === 'submitted')
                                <span class="badge text-bg-success align-self-center">{{ rtrim(rtrim(number_format((float) $attempt->score, 2, ',', '.'), '0'), ',') }}/{{ rtrim(rtrim(number_format((float) $attempt->max_score, 2, ',', '.'), '0'), ',') }}</span>
                                <a href="{{ route('quizzes.result', [$quiz, $attempt]) }}" class="btn btn-sm btn-soft">Lihat</a>
                            @else
                                <a href="{{ route('quizzes.take', [$quiz, $attempt]) }}" class="btn btn-sm btn-brand">Lanjutkan</a>
                            @endif
                        </div>
                    @empty
                        <div class="empty-state py-4"><i class="bi bi-patch-question"></i>Belum ada percobaan.</div>
                    @endforelse
                </div>
            </div>
        @else
            <div class="card card-clean">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h2 class="h6 fw-bold mb-1">Hasil pengerjaan mahasiswa</h2>
                            <p class="text-muted-2 small mb-0">Lihat rekap nilai, rata-rata, dan ekspor hasil quiz.</p>
                        </div>
                        <a href="{{ route('quizzes.results', $quiz) }}" class="btn btn-brand"><i class="bi bi-bar-chart me-1"></i>Buka rekap hasil</a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-xl-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Aturan pengerjaan</h2>
                <ul class="small text-muted-2 ps-3 mb-0 d-grid gap-2">
                    <li>Timer berjalan sejak Anda menekan mulai dan tidak berhenti saat halaman ditutup.</li>
                    <li>Jawaban dinilai otomatis setelah dikumpulkan.</li>
                    <li>Setiap percobaan disimpan sebagai riwayat terpisah.</li>
                    <li>Anda dapat mengerjakan ulang sampai batas percobaan.</li>
                    <li>Pastikan koneksi stabil sebelum mengumpulkan.</li>
                </ul>
            </div>
        </div>
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Konteks kelas</h2>
                <div class="small d-grid gap-2">
                    <div><i class="bi bi-journal-bookmark me-2 text-purple"></i>{{ $quiz->classRoom->course->name }}</div>
                    <div><i class="bi bi-easel me-2 text-purple"></i>{{ $quiz->classRoom->name }}</div>
                    <div><i class="bi bi-person-badge me-2 text-purple"></i>{{ $quiz->classRoom->lecturer->name }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
