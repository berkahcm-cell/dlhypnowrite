@extends('layouts.app')

@section('title', 'Publikasi Ilmiah')
@section('page-heading', 'Scientific Publication Center')
@section('section', 'BRIN Research & Innovation')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><div class="section-kicker mb-1">Publication center</div><h1 class="page-title">Publikasi ilmiah</h1><p class="text-muted-2 mb-0 small">Dokumentasikan artikel, prosiding, buku, dan manuskrip beserta statusnya.</p></div>
    <button class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#addPublication"><i class="bi bi-plus-lg me-1"></i>Dokumen baru</button>
</div>
<div class="row g-3">
    @forelse($publications as $publication)
        <div class="col-md-6">
            <div class="card card-clean h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between"><span class="badge badge-soft">{{ str_replace('_', ' ', $publication->type) }}</span><span class="badge text-bg-light">{{ ucfirst($publication->status) }}</span></div>
                    <h2 class="h5 fw-bold mt-3">{{ $publication->title }}</h2>
                    <p class="text-muted-2 small">{{ Str::limit($publication->abstract, 150) ?: 'Belum ada abstrak.' }}</p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @if($publication->journal)<span class="badge text-bg-light">{{ $publication->journal }}</span>@endif
                        @if($publication->doi)<span class="badge text-bg-light">DOI {{ $publication->doi }}</span>@endif
                    </div>
                    <div class="text-muted-2 mt-3" style="font-size:.72rem;"><i class="bi bi-person me-1"></i>{{ $publication->user->name }} · {{ $publication->authors }}</div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state"><i class="bi bi-file-earmark-text"></i><div class="fw-bold text-dark">Belum ada publikasi</div><div class="small mt-1">Catat manuskrip atau artikel Anda untuk mulai membangun rekam jejak.</div></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $publications->links() }}</div>

<div class="modal fade" id="addPublication" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0"><div><h2 class="h5 fw-bold mb-0">Dokumen publikasi baru</h2><div class="text-muted-2 small">Disimpan sebagai draft untuk dilengkapi.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="{{ route('research.publications.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul *</label><input name="title" class="form-control" required></div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-5"><label class="form-label">Jenis *</label><select name="type" class="form-select"><option value="journal">Artikel jurnal</option><option value="proceeding">Prosiding</option><option value="book">Buku</option><option value="book_chapter">Book chapter</option><option value="report">Laporan penelitian</option><option value="manuscript">Manuskrip</option></select></div>
                        <div class="col-md-7"><label class="form-label">Journal / penerbit</label><input name="journal" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Penulis</label><input name="authors" class="form-control" placeholder="Nama penulis, dipisahkan koma"></div>
                    <div class="mb-3"><label class="form-label">Abstrak</label><textarea name="abstract" class="form-control" rows="4"></textarea></div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-7"><label class="form-label">Kata kunci</label><input name="keywords" class="form-control"></div>
                        <div class="col-md-5"><label class="form-label">DOI</label><input name="doi" class="form-control"></div>
                    </div>
                    <div class="alert alert-light border-0 small mb-0">Status: Draft → Writing → Internal Review → Submitted → Revision → Accepted → Published.</div>
                </div>
                <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan draft</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
