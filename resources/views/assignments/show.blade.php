@extends('layouts.app')

@section('title', $assignment->title)
@section('page-heading', $assignment->title)
@section('section', 'Tugas · '.$assignment->classRoom->course->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('courses.show', $assignment->classRoom->course) }}">{{ $assignment->classRoom->course->name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tugas</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <span class="badge badge-soft">{{ str_replace('_', ' ', $assignment->type) }}</span>
                        @if($assignment->isOverdue())
                            <span class="badge text-bg-secondary">Lewat tenggat</span>
                        @else
                            <span class="badge badge-gold">Tenggat {{ $assignment->due_at->diffForHumans() }}</span>
                        @endif
                    </div>
                    <div class="text-end">
                        <div class="text-muted-2 small"><i class="bi bi-clock me-1"></i>{{ $assignment->due_at->translatedFormat('d F Y, H:i') }} WIB</div>
                        @if(! auth()->user()->isStudent())
                            <a href="{{ route('assignments.rubric.index', $assignment) }}" class="btn btn-soft btn-sm mt-2"><i class="bi bi-list-check me-1"></i>{{ $rubricReady ? 'Edit rubrik' : 'Atur rubrik' }}</a>
                        @endif
                    </div>
                </div>
                <h1 class="h3 fw-bold mb-3" style="letter-spacing:-.03em;">{{ $assignment->title }}</h1>
                <div class="prose">{!! nl2br(e($assignment->instructions)) !!}</div>
                <hr>
                <div class="d-flex flex-wrap gap-3 small text-muted-2">
                    <span><i class="bi bi-journal me-1 text-purple"></i>{{ $assignment->classRoom->name }}</span>
                    <span><i class="bi bi-award me-1 text-purple"></i>Nilai maksimal {{ rtrim(rtrim($assignment->max_score, '0'), '.') }}</span>
                    <span><i class="bi bi-calendar-check me-1 text-purple"></i>{{ $assignment->allow_late ? 'Keterlambatan diizinkan' : 'Tidak menerima keterlambatan' }}</span>
                </div>
            </div>
        </div>

        @if(auth()->user()->isStudent())
            @if($submission?->feedback)
                <div class="card card-clean mb-4 border-start border-4 border-success">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-chat-quote me-2 text-success"></i>Umpan balik dosen</h2>
                            @if($submission->score !== null)<span class="badge text-bg-success fs-6">{{ rtrim(rtrim($submission->score, '0'), '.') }} / {{ rtrim(rtrim($assignment->max_score, '0'), '.') }}</span>@endif
                        </div>
                        <div class="text-muted-2 small">{{ $submission->feedback }}</div>
                        @if($submission->assessmentDetails->isNotEmpty())
                            <div class="mt-3 pt-3 border-top">
                                <div class="fw-bold small mb-2">Rincian rubrik</div>
                                @foreach($submission->assessmentDetails as $detail)
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>{{ $detail->criterion?->name }} <span class="text-muted-2">({{ $detail->criterion?->weight }}%)</span></span>
                                        <span class="fw-semibold">{{ rtrim(rtrim($detail->score, '0'), '.') }}/100</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($submission->status === \App\Enums\SubmissionStatus::RevisionRequested)
                            <div class="alert alert-warning border-0 rounded-3 small mt-3 mb-0"><i class="bi bi-arrow-repeat me-1"></i>Dosen meminta revisi. Perbarui tulisan Anda dan kumpulkan kembali.</div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="card card-clean">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h6 fw-bold mb-0">{{ $submission ? 'Perbarui / kumpulkan ulang' : 'Kumpulkan tugas' }}</h2>
                            <div class="text-muted-2" style="font-size:.74rem;">Draft tersimpan otomatis di perangkat sebelum dikirim.</div>
                        </div>
                        @if($submission)<span class="badge text-bg-{{ $submission->status->badge() }}">{{ $submission->status->label() }}</span>@endif
                    </div>
                    <form method="POST" action="{{ route('submissions.store', $assignment) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="editor-toolbar d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-pencil me-1"></i>Editor tulisan</span>
                            <span class="word-count" id="submission-word-count"></span>
                        </div>
                        <textarea id="submission-content" name="content" class="form-control writing-area" rows="14" placeholder="Tulis atau tempel karya Anda di sini…" data-autosave="submission-{{ $assignment->id }}-{{ auth()->id() }}" data-word-count="#submission-word-count" required>{{ old('content', $submission?->content) }}</textarea>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-muted-2" style="font-size:.72rem;" data-autosave-status="submission-{{ $assignment->id }}-{{ auth()->id() }}">Draft lokal belum tersimpan.</span>
                        </div>
                        <div class="mt-3">
                            <label class="form-label" for="attachment">Lampiran (opsional)</label>
                            <input class="form-control" type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.txt,.zip">
                            <div class="text-muted-2 mt-1" style="font-size:.72rem;">PDF, DOC, DOCX, TXT, atau ZIP. Maksimal 10 MB.</div>
                            @if($submission?->attachment_path)
                                <div class="small mt-2"><i class="bi bi-paperclip me-1"></i>Lampiran sebelumnya telah tersimpan. Unggah file baru untuk menggantinya.</div>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                            <div class="text-muted-2" style="font-size:.73rem;"><i class="bi bi-shield-check me-1"></i>Versi tulisan disimpan setiap kali dikumpulkan.</div>
                            <button class="btn btn-brand" type="submit" @if($assignment->isOverdue() && !$assignment->allow_late) disabled @endif>
                                <i class="bi bi-send me-1"></i>{{ $submission ? 'Kumpulkan ulang' : 'Kumpulkan tugas' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="card card-clean">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div><h2 class="h6 fw-bold mb-0">Pengumpulan mahasiswa</h2><div class="text-muted-2" style="font-size:.74rem;">{{ $submissions->count() }} karya masuk</div></div>
                        <i class="bi bi-inbox text-purple"></i>
                    </div>
                    @forelse($submissions as $item)
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <x-user-avatar :user="$item->student" />
                                    <div><div class="fw-semibold small">{{ $item->student->name }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $item->submitted_at?->translatedFormat('d M Y, H:i') ?? 'Belum dikumpulkan' }}</div></div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge text-bg-{{ $item->status->badge() }}">{{ $item->status->label() }}</span>
                                    @if($item->score !== null)<span class="fw-bold small">{{ rtrim(rtrim($item->score,'0'),'.') }}</span>@endif
                                    @if($item->submitted_at)
                                        <button class="btn btn-sm btn-soft" data-bs-toggle="modal" data-bs-target="#grade-{{ $item->id }}"><i class="bi bi-pencil-square me-1"></i>Nilai</button>
                                    @endif
                                </div>
                            </div>
                            @if($item->content)<div class="text-muted-2 small mt-2 p-2 rounded" style="background:#f8f7fc;">{{ Str::limit($item->content, 220) }}</div>@endif
                        </div>
                    @empty
                        <div class="empty-state py-4"><i class="bi bi-inbox"></i>Belum ada mahasiswa yang mengumpulkan.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>

    <div class="col-xl-5">
        @if(auth()->user()->isStudent())
            <div class="card card-clean mb-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3">Status & riwayat</h2>
                    <div class="d-grid gap-2 small">
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Status</span><span class="badge text-bg-{{ $submission?->status->badge() ?? 'secondary' }}">{{ $submission?->status->label() ?? 'Belum dikumpulkan' }}</span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Dikumpulkan</span><span class="fw-semibold">{{ $submission?->submitted_at?->translatedFormat('d M Y, H:i') ?? '—' }}</span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Versi</span><span class="fw-semibold">{{ $submission?->versions->count() ?? 0 }}</span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Nilai</span><span class="fw-semibold">{{ $submission?->score !== null ? rtrim(rtrim($submission->score,'0'),'.') : '—' }}</span></div>
                    </div>
                    @if($submission?->versions->isNotEmpty())
                        <hr>
                        <div class="fw-bold small mb-2">Riwayat versi</div>
                        <div class="timeline">
                            @foreach($submission->versions->sortByDesc('version') as $version)
                                <div class="timeline-item done"><div class="small fw-semibold">Versi {{ $version->version }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $version->created_at->translatedFormat('d M Y, H:i') }} · {{ Str::wordCount($version->content) }} kata</div></div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2">Panduan singkat</h2>
                    <div class="small text-muted-2 d-grid gap-2">
                        <div><i class="bi bi-1-circle me-2 text-purple"></i>Tulis draft di editor; draft lokal tersimpan otomatis.</div>
                        <div><i class="bi bi-2-circle me-2 text-purple"></i>Periksa kembali sebelum menekan kumpulkan.</div>
                        <div><i class="bi bi-3-circle me-2 text-purple"></i>Jika diminta revisi, perbarui lalu kumpulkan ulang.</div>
                        <div><i class="bi bi-shield-check me-2 text-success"></i>Pengumpulan resmi memerlukan koneksi ke server.</div>
                    </div>
                </div>
            </div>
        @else
            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3">Ringkasan penilaian</h2>
                    <div class="d-grid gap-2 small">
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Total pengumpulan</span><span class="fw-bold">{{ $submissions->count() }}</span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Sudah dinilai</span><span class="fw-bold">{{ $submissions->where('status', \App\Enums\SubmissionStatus::Graded)->count() }}</span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Perlu ditinjau</span><span class="fw-bold">{{ $submissions->whereNotIn('status', [\App\Enums\SubmissionStatus::Graded])->count() }}</span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted-2">Nilai maksimal</span><span class="fw-bold">{{ rtrim(rtrim($assignment->max_score,'0'),'.') }}</span></div>
                    </div>
                    <hr>
                    <div class="small text-muted-2"><i class="bi bi-info-circle me-1"></i>Nilai dan umpan balik hanya dapat diubah oleh dosen pengampu. Mahasiswa tidak dapat mengubah nilai.</div>
                </div>
            </div>
        @endif
    </div>
</div>

@if(auth()->user()->isStudent() === false)
    @foreach($submissions as $item)
        @if($item->submitted_at)
            <div class="modal fade" id="grade-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4">
                        <div class="modal-header border-0 pb-0">
                            <div><h2 class="h6 fw-bold mb-0">Nilai karya {{ $item->student->name }}</h2><div class="text-muted-2 small">{{ $assignment->title }}</div></div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <form method="POST" action="{{ route('submissions.grade', $item) }}">
                            @csrf
                            <div class="modal-body">
                                <div class="p-2 rounded-3 small text-muted-2 mb-3" style="background:#f8f7fc; max-height:120px; overflow:auto;">{{ $item->content }}</div>
                                @if($rubricReady)
                                    <div class="alert alert-light border-0 rounded-3 small mb-3"><i class="bi bi-list-check me-1 text-purple"></i>Rubrik aktif. Beri skor 0–100 untuk setiap kriteria; nilai akhir dihitung otomatis.</div>
                                    @foreach($rubric->criteria as $criterion)
                                        <div class="mb-3">
                                            <label class="form-label d-flex justify-content-between" for="criterion-{{ $item->id }}-{{ $criterion->id }}">
                                                <span>{{ $criterion->name }}</span><span class="badge badge-soft">{{ $criterion->weight }}%</span>
                                            </label>
                                            @if($criterion->description)<div class="text-muted-2 small mb-1">{{ $criterion->description }}</div>@endif
                                            <input type="number" id="criterion-{{ $item->id }}-{{ $criterion->id }}" name="criteria_scores[{{ $criterion->id }}]" class="form-control rubric-score" data-weight="{{ $criterion->weight }}" min="0" max="100" step="0.01" value="{{ old('criteria_scores.'.$criterion->id, $item->assessmentDetails->firstWhere('rubric_criterion_id', $criterion->id)?->score) }}" required>
                                        </div>
                                    @endforeach
                                    <div class="p-2 rounded-3 text-center small mb-3" style="background:#f5f3ff;" data-rubric-max="{{ $assignment->max_score }}">Nilai akhir pratinjau: <strong data-rubric-total>—</strong> / {{ rtrim(rtrim($assignment->max_score, '0'), '.') }}</div>
                                @else
                                    @if($rubric && $rubric->criteria->isNotEmpty())
                                        <div class="alert alert-warning border-0 rounded-3 small mb-3"><i class="bi bi-exclamation-triangle me-1"></i>Total bobot rubrik belum 100%, sehingga penilaian memakai skor tunggal. <a href="{{ route('assignments.rubric.index', $assignment) }}" class="fw-semibold">Lengkapi rubrik</a>.</div>
                                    @endif
                                    <div class="mb-3"><label class="form-label">Nilai (0–{{ rtrim(rtrim($assignment->max_score,'0'),'.') }})</label><input type="number" name="score" class="form-control" min="0" max="{{ $assignment->max_score }}" step="0.01" value="{{ old('score', $item->score) }}" required></div>
                                @endif
                                <div class="mb-3"><label class="form-label">Umpan balik</label><textarea name="feedback" class="form-control" rows="4" required>{{ old('feedback', $item->feedback) }}</textarea></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" name="request_revision" value="1" id="revision-{{ $item->id }}"><label class="form-check-label small" for="revision-{{ $item->id }}">Minta mahasiswa merevisi karya</label></div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-brand">Simpan penilaian</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endif
@endsection
