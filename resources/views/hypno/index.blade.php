@extends('layouts.app')

@section('title', 'Hypno-Literacy')
@section('page-heading', 'Hypno-Literacy')
@section('section', 'Fokus & kesiapan menulis')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card card-clean overflow-hidden" style="background:linear-gradient(135deg,#2e1065,#5b21b6); color:#fff;">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <div class="small text-uppercase fw-bold mb-2" style="color:#f4d77a; letter-spacing:.08em;">Hypno-Literacy</div>
                        <h1 class="h2 fw-bold" style="letter-spacing:-.035em;">Siapkan pikiran, bukan hanya niat.</h1>
                        <p class="mb-0" style="color:#ddd6fe; max-width:560px;">Gunakan audio relaksasi, fokus, dan persiapan menulis untuk membantu Anda masuk ke sesi belajar dengan lebih tenang. Modul ini bersifat edukatif dan sukarela.</p>
                    </div>
                    <i class="bi bi-soundwave d-none d-md-block" style="font-size:4rem; color:#c4b5fd;"></i>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <span class="badge" style="background:rgba(255,255,255,.14);">Tersedia {{ $contents->count() }} audio</span>
                    <span class="badge" style="background:rgba(255,255,255,.14);">Dapat dihentikan kapan saja</span>
                    <span class="badge" style="background:rgba(255,255,255,.14);">Bukan layanan terapi</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-clean h-100">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2">Sebelum mulai</h2>
                <ul class="small text-muted-2 ps-3 mb-0 d-grid gap-2">
                    <li>Gunakan headphone dengan volume nyaman.</li>
                    <li>Duduk atau berbaring dengan posisi aman.</li>
                    <li>Hentikan audio bila merasa tidak nyaman.</li>
                    <li>Jangan mengemudi saat mendengarkan sesi relaksasi.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($contents as $content)
        <div class="col-md-6 col-xl-4">
            <div class="card card-clean h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge badge-soft">{{ $content->categoryLabel() }}</span>
                        <span class="text-muted-2" style="font-size:.72rem;"><i class="bi bi-clock me-1"></i>{{ gmdate('i:s', $content->duration_seconds ?? 0) }}</span>
                    </div>
                    <h2 class="h5 fw-bold">{{ $content->title }}</h2>
                    <p class="text-muted-2 small flex-grow-1">{{ $content->description }}</p>
                    @if($content->audio_path && file_exists(public_path($content->audio_path)))
                        <audio class="w-100 mt-2" controls preload="none" data-history-url="{{ route('hypno.record', $content) }}">
                            <source src="{{ asset($content->audio_path) }}" type="audio/wav">
                            Browser Anda tidak mendukung pemutar audio.
                        </audio>
                    @else
                        <div class="alert alert-light border-0 small mb-0">Audio belum tersedia.</div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state"><i class="bi bi-soundwave"></i>Belum ada audio yang tersedia.</div></div>
    @endforelse
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2">Evaluasi pengalaman</h2>
                <p class="text-muted-2 small">Setelah sesi, catat bagaimana perasaan dan konsentrasi Anda melalui refleksi.</p>
                <a href="{{ route('reflections.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-journal-text me-1"></i>Tulis refleksi</a>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Riwayat pemutaran</h2>
                @forelse($histories as $history)
                    <div class="list-item">
                        <span class="mini-icon"><i class="bi bi-play-fill"></i></span>
                        <div class="flex-grow-1"><div class="fw-semibold small">{{ $history->content?->title }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $history->played_at->diffForHumans() }}</div></div>
                    </div>
                @empty
                    <div class="text-muted-2 small">Belum ada riwayat pemutaran.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
