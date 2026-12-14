@extends('layouts.app')

@section('title', $title)
@section('page-heading', $title)
@section('section', 'Reports & analytics')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Laporan</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Reports & analytics</div>
        <h1 class="page-title">{{ $title }}</h1>
        <p class="text-muted-2 mb-0 small">{{ $description }}</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('reports.export', array_filter(['type' => $active, 'format' => 'pdf', 'class_id' => $classId])) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
        <a href="{{ route('reports.export', array_filter(['type' => $active, 'format' => 'xlsx', 'class_id' => $classId])) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a href="{{ route('reports.export', array_filter(['type' => $active, 'format' => 'csv', 'class_id' => $classId])) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
    </div>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item"><a class="nav-link {{ $active === 'academic' ? 'active' : '' }}" href="{{ route('reports.academic') }}">Akademik</a></li>
    <li class="nav-item"><a class="nav-link {{ $active === 'research' ? 'active' : '' }}" href="{{ route('reports.research') }}">Penelitian & Inovasi</a></li>
    <li class="nav-item"><a class="nav-link {{ $active === 'pwa' ? 'active' : '' }}" href="{{ route('reports.pwa') }}">PWA</a></li>
</ul>

@if($active === 'academic')
    <div class="card card-clean mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('reports.academic') }}" class="row g-2 align-items-center">
                <div class="col-auto"><label class="col-form-label small fw-semibold" for="class_id">Filter kelas</label></div>
                <div class="col-sm-5">
                    <select class="form-select form-select-sm" id="class_id" name="class_id">
                        <option value="">Semua kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected($classId === $class->id)>{{ $class->course?->code }} · {{ $class->course?->name }} — {{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto"><button class="btn btn-soft btn-sm">Terapkan</button></div>
                @if($classId)<div class="col-auto"><a href="{{ route('reports.academic') }}" class="btn btn-light btn-sm">Reset</a></div>@endif
            </form>
        </div>
    </div>
@endif

@include('reports.partials.sections', ['sections' => $sections])

<div class="text-muted-2 small"><i class="bi bi-info-circle me-1"></i>Laporan dibuat dari data terkini. Ekspor Excel memuat setiap bagian sebagai sheet terpisah.</div>
@endsection
