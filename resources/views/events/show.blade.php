@extends('layouts.public')

@section('title', $event->title)

@section('content')
<section class="section-tight" style="padding-top:2.5rem;">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Agenda</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($event->title, 42) }}</li>
            </ol>
        </nav>

        @if($event->status === 'draft')
            <div class="alert alert-warning border-0 rounded-4"><i class="bi bi-eye me-2"></i>Pratinjau draft. Agenda ini belum dipublikasikan.</div>
        @elseif($event->status === 'cancelled')
            <div class="alert alert-danger border-0 rounded-4"><i class="bi bi-x-circle me-2"></i>Agenda ini telah dibatalkan.</div>
        @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card card-clean overflow-hidden mb-4">
                    @if($event->posterUrl())
                        <img src="{{ $event->posterUrl() }}" class="event-poster event-poster-lg" alt="Poster {{ $event->title }}">
                    @else
                        <div class="event-cover event-cover-lg">
                            <i class="bi bi-{{ $event->type === 'workshop' ? 'tools' : 'mic' }}"></i>
                            <span>{{ $event->typeLabel() }}</span>
                        </div>
                    @endif
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge badge-soft">{{ $event->typeLabel() }}</span>
                            <span class="badge badge-gold">{{ $event->modeLabel() }}</span>
                            <span class="badge text-bg-{{ $event->statusBadge() }}">{{ $event->statusLabel() }}</span>
                        </div>
                        <h1 class="h2 fw-bold mb-3" style="letter-spacing:-.035em;">{{ $event->title }}</h1>
                        <div class="d-flex flex-wrap gap-4 small text-muted-2 mb-4">
                            <span><i class="bi bi-calendar-event me-1 text-purple"></i>{{ $event->starts_at->translatedFormat('l, d F Y') }}</span>
                            <span><i class="bi bi-clock me-1 text-purple"></i>{{ $event->starts_at->format('H:i') }}–{{ $event->ends_at->format('H:i') }} WIB</span>
                            @if($event->speaker)<span><i class="bi bi-person-badge me-1 text-purple"></i>{{ $event->speaker }}</span>@endif
                        </div>
                        <div class="prose">{!! nl2br(e($event->description)) !!}</div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card card-clean h-100">
                            <div class="card-body p-4">
                                <h2 class="h6 fw-bold mb-3"><i class="bi bi-info-circle me-2 text-purple"></i>Informasi kegiatan</h2>
                                <div class="small d-grid gap-2">
                                    <div><i class="bi bi-calendar3 me-2 text-purple"></i>{{ $event->starts_at->translatedFormat('l, d F Y') }}</div>
                                    <div><i class="bi bi-clock me-2 text-purple"></i>{{ $event->starts_at->format('H:i') }}–{{ $event->ends_at->format('H:i') }} WIB</div>
                                    <div><i class="bi bi-geo-alt me-2 text-purple"></i>{{ $event->mode === 'online' ? 'Online' : ($event->location ?: 'Lokasi menyusul') }}</div>
                                    <div><i class="bi bi-people me-2 text-purple"></i>{{ $remaining === null ? 'Kuota tidak dibatasi' : $remaining.' kursi tersisa dari '.$event->capacity }}</div>
                                </div>
                                @if($event->speaker)
                                    <hr>
                                    <div class="small"><span class="text-muted-2 d-block">Narasumber</span><strong>{{ $event->speaker }}</strong>@if($event->speaker_affiliation)<span class="text-muted-2 d-block">{{ $event->speaker_affiliation }}</span>@endif</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-clean h-100">
                            <div class="card-body p-4">
                                <h2 class="h6 fw-bold mb-3"><i class="bi bi-camera-video me-2 text-purple"></i>Akses kegiatan</h2>
                                @if($event->mode !== 'offline')
                                    @if($event->meeting_url && $canSeeMeeting)
                                        <p class="small text-muted-2">Tautan meeting tersedia untuk peserta terdaftar.</p>
                                        <a href="{{ $event->meeting_url }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm w-100"><i class="bi bi-box-arrow-up-right me-1"></i>Buka tautan meeting</a>
                                    @elseif($event->meeting_url)
                                        <p class="small text-muted-2 mb-0"><i class="bi bi-lock me-1"></i>Tautan meeting akan tersedia setelah Anda terdaftar.</p>
                                    @else
                                        <p class="small text-muted-2 mb-0">Tautan meeting akan diumumkan oleh penyelenggara.</p>
                                    @endif
                                @endif
                                @if($event->mode !== 'online')
                                    <p class="small text-muted-2 mb-0 mt-3"><i class="bi bi-geo-alt me-1"></i>{{ $event->location ?: 'Lokasi akan diumumkan.' }}</p>
                                @endif
                                @if($event->registration_deadline)
                                    <div class="small text-muted-2 mt-3"><i class="bi bi-hourglass-split me-1"></i>Pendaftaran ditutup {{ $event->registrationDeadline()->translatedFormat('d M Y, H:i') }} WIB.</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card card-clean sticky-top" style="top:92px;">
                    <div class="card-body p-4">
                        @if($registration?->isActive() && $event->status !== 'cancelled')
                            <div class="text-center mb-3">
                                <span class="badge text-bg-{{ $registration->statusBadge() }} mb-2">{{ $registration->statusLabel() }}</span>
                                <h2 class="h5 fw-bold mb-1">Anda terdaftar</h2>
                                <p class="text-muted-2 small mb-0">Tunjukkan kode tiket saat kegiatan berlangsung.</p>
                            </div>
                            <div class="p-3 rounded-3 text-center mb-3" style="background:#f5f3ff;">
                                <div class="text-muted-2" style="font-size:.7rem; text-transform:uppercase; letter-spacing:.08em; font-weight:700;">Kode tiket</div>
                                <div class="fw-bold fs-5 mt-1" style="letter-spacing:.06em;">{{ $registration->registration_code }}</div>
                            </div>
                            @if($registration->status === 'registered' && $event->starts_at->isFuture())
                                <form method="POST" action="{{ route('events.cancel', $event->slug) }}" data-confirm="Batalkan pendaftaran agenda ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link btn-sm text-danger text-decoration-none p-0">Batalkan pendaftaran</button>
                                </form>
                            @endif
                        @else
                            @if(! $event->isPubliclyVisible() || $event->status === 'draft')
                                <p class="text-muted-2 small mb-0">Agenda masih draft. Publikasikan untuk membuka pendaftaran.</p>
                            @elseif($registration?->status === 'cancelled')
                                <div class="alert alert-light border-0 rounded-3 small">Pendaftaran Anda sebelumnya telah dibatalkan.</div>
                                @if($event->isRegistrationOpen() && ($remaining === null || $remaining > 0))
                                    <form method="POST" action="{{ route('events.register', $event->slug) }}">
                                        @csrf
                                        <button class="btn btn-brand w-100"><i class="bi bi-ticket-perforated me-1"></i>Daftar kembali</button>
                                    </form>
                                @endif
                            @elseif($event->status === 'completed')
                                <p class="text-muted-2 small mb-0">Agenda ini telah selesai. Terima kasih kepada seluruh peserta.</p>
                            @elseif($event->status === 'cancelled')
                                <p class="text-muted-2 small mb-0">Agenda ini dibatalkan oleh penyelenggara.</p>
                            @elseif(! $event->isRegistrationOpen())
                                <p class="text-muted-2 small mb-0"><i class="bi bi-lock me-1"></i>Pendaftaran sudah ditutup.</p>
                            @elseif($remaining !== null && $remaining <= 0)
                                <p class="text-muted-2 small mb-0"><i class="bi bi-people me-1"></i>Kuota peserta sudah penuh.</p>
                            @elseif(auth()->check())
                                <div class="text-center mb-3">
                                    <i class="bi bi-ticket-perforated fs-2 text-purple"></i>
                                    <h2 class="h5 fw-bold mt-2 mb-1">Daftar sebagai peserta</h2>
                                    <p class="text-muted-2 small mb-0">Anda akan mendapatkan kode tiket dan akses informasi kegiatan.</p>
                                </div>
                                <form method="POST" action="{{ route('events.register', $event->slug) }}">
                                    @csrf
                                    <button class="btn btn-brand w-100"><i class="bi bi-check2-circle me-1"></i>Daftar sekarang</button>
                                </form>
                            @else
                                <div class="text-center">
                                    <i class="bi bi-ticket-perforated fs-2 text-purple"></i>
                                    <h2 class="h5 fw-bold mt-2 mb-1">Ingin mengikuti agenda ini?</h2>
                                    <p class="text-muted-2 small">Masuk ke akun dlhypnowrite untuk mendaftar dan mendapatkan kode tiket.</p>
                                    <a href="{{ route('login') }}" class="btn btn-brand w-100">Masuk untuk mendaftar</a>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
