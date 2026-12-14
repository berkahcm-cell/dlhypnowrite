@extends('layouts.app')

@section('title', 'Laporan & Analitik')
@section('page-heading', 'Laporan & analitik')
@section('section', 'Reports & analytics')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Reports & analytics</div>
        <h1 class="page-title">Laporan & analitik</h1>
        <p class="text-muted-2 mb-0 small">Pantau pembelajaran, penelitian, dan PWA. Semua laporan dapat diekspor ke PDF, Excel, dan CSV.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach($stats as $stat)
        <div class="col-6 col-md-3">
            <div class="card card-clean stat-card">
                <span class="stat-icon tone-{{ $stat['tone'] }}"><i class="bi bi-{{ $stat['icon'] }}"></i></span>
                <div class="stat-value mt-3">{{ number_format($stat['value'], 0, ',', '.') }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-clean h-100">
            <div class="card-body p-4 d-flex flex-column">
                <span class="stat-icon tone-purple mb-3"><i class="bi bi-mortarboard"></i></span>
                <h2 class="h5 fw-bold">Laporan Akademik</h2>
                <p class="text-muted-2 small flex-grow-1">Rekap mahasiswa, kelas, materi, pengumpulan tugas, nilai, diskusi, refleksi, dan hasil quiz.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('reports.academic') }}" class="btn btn-brand btn-sm">Buka laporan <i class="bi bi-arrow-right ms-1"></i></a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('reports.export', ['type' => 'academic', 'format' => 'pdf']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">PDF</a>
                        <a href="{{ route('reports.export', ['type' => 'academic', 'format' => 'xlsx']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">Excel</a>
                        <a href="{{ route('reports.export', ['type' => 'academic', 'format' => 'csv']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">CSV</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-clean h-100">
            <div class="card-body p-4 d-flex flex-column">
                <span class="stat-icon tone-violet mb-3"><i class="bi bi-search"></i></span>
                <h2 class="h5 fw-bold">Laporan Penelitian & Inovasi</h2>
                <p class="text-muted-2 small flex-grow-1">Ide, proposal, proyek, dataset, publikasi, inovasi, HKI, dan peluang riset.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('reports.research') }}" class="btn btn-brand btn-sm">Buka laporan <i class="bi bi-arrow-right ms-1"></i></a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('reports.export', ['type' => 'research', 'format' => 'pdf']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">PDF</a>
                        <a href="{{ route('reports.export', ['type' => 'research', 'format' => 'xlsx']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">Excel</a>
                        <a href="{{ route('reports.export', ['type' => 'research', 'format' => 'csv']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">CSV</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-clean h-100">
            <div class="card-body p-4 d-flex flex-column">
                <span class="stat-icon tone-gold mb-3"><i class="bi bi-phone"></i></span>
                <h2 class="h5 fw-bold">Laporan PWA</h2>
                <p class="text-muted-2 small flex-grow-1">Perangkat terdaftar, subscription, materi offline, sinkronisasi, dan log notifikasi.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('reports.pwa') }}" class="btn btn-brand btn-sm">Buka laporan <i class="bi bi-arrow-right ms-1"></i></a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('reports.export', ['type' => 'pwa', 'format' => 'pdf']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">PDF</a>
                        <a href="{{ route('reports.export', ['type' => 'pwa', 'format' => 'xlsx']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">Excel</a>
                        <a href="{{ route('reports.export', ['type' => 'pwa', 'format' => 'csv']) }}" class="btn btn-outline-brand btn-sm flex-grow-1">CSV</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
