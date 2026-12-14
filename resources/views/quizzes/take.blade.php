@extends('layouts.app')

@section('title', 'Mengerjakan: '.$quiz->title)
@section('page-heading', $quiz->title)
@section('section', 'Quiz · '.$quiz->classRoom->course->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('quizzes.index') }}">Quiz</a></li>
                <li class="breadcrumb-item active">Percobaan {{ $attempt->attempt_number }}</li>
            </ol>
        </nav>
        <h1 class="page-title">{{ $quiz->title }}</h1>
        <p class="text-muted-2 mb-0 small">{{ $questions->count() }} soal · {{ $quiz->typeLabel() }}</p>
    </div>
    <div class="card card-clean px-3 py-2 {{ $remainingSeconds !== null && $remainingSeconds <= 60 ? 'border-danger' : '' }}">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-stopwatch fs-4 {{ $remainingSeconds !== null && $remainingSeconds <= 60 ? 'text-danger' : 'text-purple' }}"></i>
            <div>
                <div class="text-muted-2" style="font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; font-weight:700;">Sisa waktu</div>
                @if($remainingSeconds !== null)
                    <div class="fw-bold fs-5" data-quiz-timer data-remaining-seconds="{{ $remainingSeconds }}">--:--</div>
                @else
                    <div class="fw-bold">Tanpa batas waktu</div>
                @endif
            </div>
        </div>
    </div>
</div>

<form id="quiz-form" data-quiz-form method="POST" action="{{ route('quizzes.submit', [$quiz, $attempt]) }}" data-confirm="Kumpulkan jawaban sekarang? Jawaban tidak dapat diubah setelah dikumpulkan.">
    @csrf
    <div class="row g-4">
        <div class="col-xl-9">
            @foreach($questions as $question)
                @php($current = old('answers.'.$question->id, $answers->get($question->id)?->answer))
                <div class="card card-clean mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar" style="width:34px;height:34px;font-size:.78rem;">{{ $loop->iteration }}</span>
                                <span class="badge badge-soft">{{ $question->typeLabel() }}</span>
                            </div>
                            <span class="text-muted-2 small">{{ rtrim(rtrim(number_format((float) $question->points, 2, ',', '.'), '0'), ',') }} poin</span>
                        </div>
                        <div class="fw-semibold mb-3">{{ $question->question }}</div>

                        @if($question->type === 'multiple_choice')
                            <div class="d-grid gap-2">
                                @foreach(($question->options ?? []) as $index => $option)
                                    <label class="d-flex align-items-start gap-2 p-3 rounded-3 border" style="cursor:pointer; background:#fcfbff;">
                                        <input class="form-check-input mt-1" type="radio" name="answers[{{ $question->id }}]" value="{{ $index }}" @checked((string) $current === (string) $index)>
                                        <span class="small">{{ chr(65 + $index) }}. {{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif($question->type === 'true_false')
                            <div class="d-flex flex-wrap gap-3">
                                <label class="d-flex align-items-center gap-2 p-3 rounded-3 border flex-grow-1" style="cursor:pointer; background:#fcfbff;">
                                    <input class="form-check-input mt-0" type="radio" name="answers[{{ $question->id }}]" value="true" @checked((string) $current === 'true')>
                                    <span class="small fw-semibold">Benar</span>
                                </label>
                                <label class="d-flex align-items-center gap-2 p-3 rounded-3 border flex-grow-1" style="cursor:pointer; background:#fcfbff;">
                                    <input class="form-check-input mt-0" type="radio" name="answers[{{ $question->id }}]" value="false" @checked((string) $current === 'false')>
                                    <span class="small fw-semibold">Salah</span>
                                </label>
                            </div>
                        @else
                            <input class="form-control" type="text" name="answers[{{ $question->id }}]" value="{{ $current }}" placeholder="Tulis jawaban singkat Anda…" maxlength="5000">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="col-xl-3">
            <div class="card card-clean sticky-top" style="top:92px;">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2">Sebelum mengumpulkan</h2>
                    <ul class="small text-muted-2 ps-3 mb-3 d-grid gap-2">
                        <li>Periksa semua jawaban.</li>
                        <li>Pastikan tidak ada soal yang terlewat.</li>
                        <li>Jawaban tidak dapat diubah setelah dikirim.</li>
                    </ul>
                    <button type="submit" class="btn btn-brand w-100"><i class="bi bi-send me-1"></i>Kumpulkan jawaban</button>
                    <div class="text-muted-2 mt-2" style="font-size:.72rem;"><i class="bi bi-shield-check me-1"></i>Penilaian otomatis setelah dikumpulkan.</div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
