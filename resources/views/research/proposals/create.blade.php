@extends('layouts.app')

@section('title', 'Proposal Penelitian Baru')
@section('page-heading', 'Proposal penelitian baru')
@section('section', 'Research proposal builder')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('research.proposals.index') }}">Proposal penelitian</a></li><li class="breadcrumb-item active">Baru</li></ol>
</nav>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card card-clean">
            <div class="card-body p-4">
                <div class="section-kicker mb-1">Langkah pertama</div>
                <h1 class="h4 fw-bold mb-1">Tentukan judul dan abstrak awal.</h1>
                <p class="text-muted-2 small mb-4">Setelah dibuat, Anda dapat mengisi 13 bagian proposal secara bertahap.</p>
                <form method="POST" action="{{ route('research.proposals.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="research_idea_id">Kembangkan dari ide penelitian</label>
                        <select class="form-select" id="research_idea_id" name="research_idea_id">
                            <option value="">Tidak terhubung ke ide tertentu</option>
                            @foreach($ideas as $idea)
                                <option value="{{ $idea->id }}" @selected(old('research_idea_id') == $idea->id)>{{ $idea->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul proposal *</label>
                        <input class="form-control" id="title" name="title" value="{{ old('title') }}" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="abstract">Abstrak awal</label>
                        <textarea class="form-control" id="abstract" name="abstract" rows="6" placeholder="Ringkasan singkat masalah, tujuan, dan metode…">{{ old('abstract') }}</textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('research.proposals.index') }}" class="btn btn-light">Batal</a>
                        <button class="btn btn-brand"><i class="bi bi-arrow-right me-1"></i>Buat & mulai menyusun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Bagian proposal</h2>
                <ol class="small text-muted-2 ps-3 mb-0 d-grid gap-2">
                    <li>Judul</li><li>Abstrak</li><li>Latar belakang</li><li>Identifikasi masalah</li><li>Rumusan masalah</li><li>Tujuan</li><li>Manfaat</li><li>Tinjauan pustaka</li><li>Kerangka pemikiran</li><li>Metodologi</li><li>Jadwal</li><li>Anggaran</li><li>Daftar pustaka & lampiran</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
