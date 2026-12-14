@extends('layouts.app')

@section('title', 'Referensi Ilmiah')
@section('page-heading', 'Research Reference Hub')
@section('section', 'BRIN Research & Innovation')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><div class="section-kicker mb-1">Reference hub</div><h1 class="page-title">Referensi ilmiah</h1><p class="text-muted-2 mb-0 small">Simpan metadata, tautan sumber, DOI, dan catatan. Verifikasi selalu sumber aslinya.</p></div>
    <button class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#addReference"><i class="bi bi-plus-lg me-1"></i>Tambah referensi</button>
</div>
<div class="card card-clean mb-4">
    <div class="card-body p-3">
        <form class="row g-2 align-items-center" method="GET">
            <div class="col"><input name="q" value="{{ $search }}" class="form-control" placeholder="Cari judul, penulis, atau jurnal…"></div>
            <div class="col-auto"><button class="btn btn-soft">Cari</button></div>
        </form>
    </div>
</div>
<div class="card card-clean data-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Judul</th><th>Penulis / Tahun</th><th>Sumber</th><th>DOI</th><th></th></tr></thead>
            <tbody>
            @forelse($references as $reference)
                <tr>
                    <td><div class="fw-semibold small">{{ $reference->title }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $reference->journal }}</div></td>
                    <td class="small">{{ $reference->authors }}<br><span class="text-muted-2">{{ $reference->year }}</span></td>
                    <td><span class="badge badge-soft">{{ $reference->source ?: 'Manual' }}</span></td>
                    <td class="small text-muted-2">{{ $reference->doi ?: '—' }}</td>
                    <td class="text-end">@if($reference->url)<a href="{{ $reference->url }}" target="_blank" rel="noopener" class="btn btn-sm btn-light"><i class="bi bi-box-arrow-up-right"></i></a>@endif</td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty-state py-4"><i class="bi bi-bookmarks"></i>Belum ada referensi. Tambahkan sumber pertama Anda.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $references->links() }}</div>

<div class="modal fade" id="addReference" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0"><div><h2 class="h5 fw-bold mb-0">Tambah referensi</h2><div class="text-muted-2 small">Catat sumber dan tanggal akses secara jujur.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="{{ route('research.references.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul *</label><input name="title" class="form-control" required></div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-7"><label class="form-label">Penulis</label><input name="authors" class="form-control" placeholder="Nama penulis"></div>
                        <div class="col-md-5"><label class="form-label">Tahun</label><input name="year" type="number" class="form-control" min="1900" max="2100"></div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6"><label class="form-label">Jurnal / penerbit</label><input name="journal" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Kategori</label><input name="category" class="form-control" placeholder="Jurnal, buku, prosiding…"></div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6"><label class="form-label">DOI</label><input name="doi" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Sumber</label><input name="source" class="form-control" placeholder="BRIN, Google Scholar, manual…"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">URL sumber</label><input name="url" type="url" class="form-control" placeholder="https://"></div>
                    <div class="mb-3"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
                    <div class="alert alert-light border-0 small mb-0"><i class="bi bi-info-circle me-1"></i>Aplikasi ini bukan sistem resmi BRIN. Sumber eksternal wajib diverifikasi dan hak cipta dihormati.</div>
                </div>
                <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan referensi</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
