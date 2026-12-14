@extends('layouts.app')

@section('title', 'Hasil: '.$quiz->title)
@section('page-heading', 'Hasil quiz')
@section('section', 'Quiz · '.$quiz->classRoom->course->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('quizzes.index') }}">Quiz</a></li>
        <li class="breadcrumb-item"><a href="{{ route('quizzes.show', $quiz) }}">{{ Str::limit($quiz->title, 38) }}</a></li>
        <li class="breadcrumb-item active">Hasil</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-clean mb-4" style="background:linear-gradient(135deg,#2e1065,#5b21b6); color:#fff;">
            <div class="card-body p-4 p-lg-5 text-center">
                <div class="small text-uppercase fw-bold mb-3" style="color:#f4d77a; letter-spacing:.08em;">Hasil pengerjaan</div>
                <div class="display-4 fw-bold">{{ rtrim(rtrim(number_format((float) $attempt->score, 2, ',', '.'), '0'), ',') }}</div>
                <div style="color:#ddd6fe;">dari {{ rtrim(rtrim(number_format((float) $attempt->max_score, 2, ',', '.'), '0'), ',') }}</div>
                <div class="mt-4">
                    <div class="d-flex justify-content-between small mb-1"><span style="color:#ddd6fe;">Persentase</span><span class="fw-bold">{{ $attempt->percentage() }}%</span></div>
                    <div class="progress" style="height:9px; background:rgba(255,255,255,.18);"><div class="progress-bar" style="width:{{ $attempt->percentage() }}%; background:#f4d77a;"></div></div>
                </div>
                <div class="small mt-3" style="color:#c4b5fd;">Percobaan {{ $attempt->attempt_number }} · {{ $attempt->submitted_at?->translatedFormat('d M Y, H:i') }}</div>
            </div>
        </div>
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Detail percobaan</h2>
                <div class="d-grid gap-2 small">
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Mahasiswa</span><span class="fw-semibold">{{ $attempt->student?->name ?? auth()->user()->name }}</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Benar</span><span class="fw-semibold">{{ $attempt->answers->where('is_correct', true)->count() }} dari {{ $questions->count() }}</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Status</span><span class="badge text-bg-success">Selesai</span></div>
                </div>
            </div>
        </div>
        <div class="d-grid gap-2">
            <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-brand"><i class="bi bi-arrow-left me-1"></i>Kembali ke quiz</a>
            <a href="{{ route('quizzes.index') }}" class="btn btn-soft">Semua quiz</a>
        </div>
    </div>
    <div class="col-lg-8">
        <h2 class="h6 fw-bold mb-3">Pembahasan jawaban</h2>
        @foreach($questions as $question)
            @php
                $answer = $answers->get($question->id);
                $isCorrect = (bool) $answer?->is_correct;
            @endphp
            <div class="card card-clean mb-3 border-start border-4 {{ $isCorrect ? 'border-success' : 'border-danger' }}">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between gap-2 mb-2">
                        <span class="badge {{ $isCorrect ? 'text-bg-success' : 'text-bg-danger' }}"><i class="bi bi-{{ $isCorrect ? 'check2' : 'x' }} me-1"></i>{{ $isCorrect ? 'Benar' : 'Belum tepat' }}</span>
                        <span class="text-muted-2 small">{{ rtrim(rtrim(number_format((float) ($answer?->points_awarded ?? 0), 2, ',', '.'), '0'), ',') }}/{{ rtrim(rtrim(number_format((float) $question->points, 2, ',', '.'), '0'), ',') }} poin</span>
                    </div>
                    <div class="fw-semibold mb-2">{{ $loop->iteration }}. {{ $question->question }}</div>
                    <div class="small"><span class="text-muted-2">Jawaban Anda:</span> <strong>{{ $question->answerLabel($answer?->answer) }}</strong></div>
                    @if(! $isCorrect)
                        <div class="small mt-1"><span class="text-muted-2">Jawaban benar:</span> <strong class="text-success">{{ $question->correctAnswerLabel() }}</strong></div>
                    @endif
                    @if($question->explanation)
                        <div class="small text-muted-2 mt-3 p-2 rounded" style="background:#f8f7fc;"><i class="bi bi-info-circle me-1"></i>{{ $question->explanation }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
