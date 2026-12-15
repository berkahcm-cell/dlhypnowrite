@extends('layouts.public')

@section('title', 'Agenda Workshop & Seminar')

@section('content')
<section class="hero" style="padding:4.5rem 0 3.5rem;">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="eyebrow mb-3"><i class="bi bi-calendar-event"></i> Agenda · Workshop · Seminar</div>
                <h1>Belajar, berjejaring,<br><em>dan bertumbuh bersama.</em></h1>
                <p class="hero-copy mt-4">Ikuti workshop dan seminar untuk memperdalam literasi, menulis kreatif, penelitian, dan inovasi. Daftar sebagai peserta dan simpan kode tiket Anda.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @auth
                    <a href="{{ route('events.mine') }}" class="btn btn-brand"><i class="bi bi-ticket-perforated me-2"></i>Agenda saya</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-brand">Masuk untuk mendaftar</a>
                @endauth
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="section-kicker mb-1">Jadwal</div>
                <h2 class="section-title mb-1">Agenda mendatang</h2>
                <p class="text-muted-2 mb-0">Pilih kegiatan yang sesuai dengan minat dan kebutuhan belajar Anda.</p>
            </div>
            <div class="btn-group" role="group" aria-label="Filter jenis agenda">
                <a href="{{ route('events.index') }}" class="btn btn-sm {{ $type === null ? 'btn-brand' : 'btn-outline-brand' }}">Semua</a>
                <a href="{{ route('events.index', ['type' => 'workshop']) }}" class="btn btn-sm {{ $type === 'workshop' ? 'btn-brand' : 'btn-outline-brand' }}">Workshop</a>
                <a href="{{ route('events.index', ['type' => 'seminar']) }}" class="btn btn-sm {{ $type === 'seminar' ? 'btn-brand' : 'btn-outline-brand' }}">Seminar</a>
            </div>
        </div>
        <div class="row g-4">
            @forelse($upcoming as $event)
                <div class="col-md-6 col-xl-4">
                    @include('events.partials.card', ['event' => $event, 'registration' => $myRegistrations->get($event->id)])
                </div>
            @empty
                <div class="col-12">
                    <div class="card card-clean empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <div class="fw-bold text-dark">Belum ada agenda mendatang</div>
                        <div class="small mt-1">Pantau halaman ini untuk workshop dan seminar berikutnya.</div>
                    </div>
                </div>
            @endforelse
        </div>

        @if($past->isNotEmpty())
            <hr class="my-5">
            <div class="mb-4">
                <div class="section-kicker mb-1">Arsip</div>
                <h2 class="section-title mb-1">Agenda yang telah berlangsung</h2>
            </div>
            <div class="row g-4">
                @foreach($past as $event)
                    <div class="col-md-6 col-xl-4">
                        @include('events.partials.card', ['event' => $event, 'registration' => $myRegistrations->get($event->id)])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
