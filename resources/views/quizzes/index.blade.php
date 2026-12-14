@extends('layouts.app')

@section('title', 'Quiz & Evaluation')
@section('page-heading', 'Quiz & evaluasi')
@section('section', 'Digital Learning')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Quiz & evaluation</div>
        <h1 class="page-title">Quiz</h1>
        <p class="text-muted-2 mb-0 small">{{ auth()->user()->isStudent() ? 'Uji pemahaman Anda dengan pre-test, post-test, dan latihan.' : 'Pantau quiz kelas dan hasil pengerjaan mahasiswa.' }}</p>
    </div>
    @if(!auth()->user()->isStudent())
        <a href="/admin/quizzes" class="btn btn-soft"><i class="bi bi-gear me-1"></i>Kelola di panel admin</a>
    @endif
</div>

<div class="row g-4">
    @forelse($quizzes as $quiz)
        @php
            $studentAttempts = auth()->user()->isStudent() ? $quiz->attempts : collect();
            $submitted = $studentAttempts->where('status', 'submitted');
            $active = $studentAttempts->firstWhere('status', 'in_progress');
            $remaining = max(0, $quiz->max_attempts - $submitted->count());
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card card-clean card-lift h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge badge-soft">{{ $quiz->typeLabel() }}</span>
                        <span class="text-muted-2" style="font-size:.72rem;"><i class="bi bi-patch-question me-1"></i>{{ $quiz->questions_count }} soal</span>
                    </div>
                    <h2 class="h5 fw-bold">{{ $quiz->title }}</h2>
                    <p class="text-muted-2 small flex-grow-1">{{ Str::limit($quiz->description, 130) }}</p>
                    <div class="d-flex flex-wrap gap-2 small text-muted-2 mb-3">
                        <span><i class="bi bi-journal me-1 text-purple"></i>{{ $quiz->classRoom?->course?->name }}</span>
                        <span><i class="bi bi-clock me-1 text-purple"></i>{{ $quiz->duration_minutes ? $quiz->duration_minutes.' menit' : 'Tanpa timer' }}</span>
                    </div>
                    @if(auth()->user()->isStudent())
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted-2">Percobaan</span>
                            <span class="fw-semibold">{{ $submitted->count() }}/{{ $quiz->max_attempts }}</span>
                        </div>
                        @if($submitted->isNotEmpty())
                            <div class="small text-muted-2 mb-2">Nilai terbaik: <strong class="text-dark">{{ rtrim(rtrim(number_format((float) $submitted->max('score'), 2, ',', '.'), '0'), ',') }}</strong></div>
                        @endif
                        @if($active)
                            <a href="{{ route('quizzes.take', [$quiz, $active]) }}" class="btn btn-brand btn-sm"><i class="bi bi-play-fill me-1"></i>Lanjutkan pengerjaan</a>
                        @else
                            <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-soft btn-sm">{{ $remaining > 0 && $quiz->isAvailable() ? 'Lihat & mulai' : 'Lihat detail' }} <i class="bi bi-arrow-right ms-1"></i></a>
                        @endif
                    @else
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="small text-muted-2"><i class="bi bi-people me-1"></i>{{ $quiz->attempts_count }} percobaan</span>
                            <a href="{{ route('quizzes.results', $quiz) }}" class="btn btn-soft btn-sm">Lihat hasil <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state"><i class="bi bi-patch-question"></i><div class="fw-bold text-dark">Belum ada quiz</div><div class="small mt-1">{{ auth()->user()->isStudent() ? 'Quiz yang diterbitkan dosen akan tampil di sini.' : 'Buat quiz melalui panel admin.' }}</div></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $quizzes->links() }}</div>
@endsection
