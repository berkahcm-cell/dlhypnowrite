@extends('layouts.app')

@section('title', 'Agenda Saya')
@section('page-heading', 'Agenda saya')
@section('section', 'Workshop & seminar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Workshop & seminar</div>
        <h1 class="page-title">Agenda saya</h1>
        <p class="text-muted-2 mb-0 small">Agenda yang Anda daftarkan beserta kode tiket dan status kehadiran.</p>
    </div>
    <a href="{{ route('events.index') }}" class="btn btn-soft"><i class="bi bi-calendar-event me-1"></i>Jelajahi agenda</a>
</div>

<div class="row g-4">
    @forelse($registrations as $registration)
        @php($event = $registration->event)
        <div class="col-lg-6">
            <div class="card card-clean h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge badge-soft">{{ $event->typeLabel() }}</span>
                            <span class="badge badge-gold">{{ $event->modeLabel() }}</span>
                        </div>
                        <span class="badge text-bg-{{ $registration->statusBadge() }}">{{ $registration->statusLabel() }}</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">{{ $event->title }}</h2>
                    <div class="small text-muted-2 mb-2"><i class="bi bi-calendar-event me-1 text-purple"></i>{{ $event->starts_at->translatedFormat('l, d F Y, H:i') }} WIB</div>
                    <div class="small text-muted-2 mb-3"><i class="bi bi-geo-alt me-1 text-purple"></i>{{ $event->mode === 'online' ? 'Online' : ($event->location ?: 'Lokasi menyusul') }}</div>
                    <div class="p-3 rounded-3 d-flex justify-content-between align-items-center mb-3" style="background:#f5f3ff;">
                        <span class="text-muted-2" style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em;">Kode tiket</span>
                        <strong style="letter-spacing:.06em;">{{ $registration->registration_code }}</strong>
                    </div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-soft btn-sm">Detail agenda <i class="bi bi-arrow-right ms-1"></i></a>
                        @if($registration->status === 'registered' && $event->starts_at->isFuture())
                            <form method="POST" action="{{ route('events.cancel', $event->slug) }}" data-confirm="Batalkan pendaftaran agenda ini?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link btn-sm text-danger text-decoration-none p-0">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-clean empty-state">
                <i class="bi bi-calendar-plus"></i>
                <div class="fw-bold text-dark">Belum ada agenda yang diikuti</div>
                <div class="small mt-1">Jelajahi workshop dan seminar yang tersedia.</div>
                <a href="{{ route('events.index') }}" class="btn btn-brand btn-sm mt-3">Lihat agenda</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
