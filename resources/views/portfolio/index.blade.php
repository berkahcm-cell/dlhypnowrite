@extends('layouts.app')

@section('title', 'Portofolio')
@section('page-heading', 'Portofolio karya')
@section('section', 'Karya & pencapaian')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="page-title">Portofolio</h1><p class="text-muted-2 mb-0 small">Kumpulkan karya, atur visibilitas, dan bangun rekam jejak kreatif Anda.</p></div>
    <button class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#addPortfolio"><i class="bi bi-plus-lg me-1"></i>Tambah karya</button>
</div>
<div class="row g-4">
    @forelse($portfolios as $portfolio)
        <div class="col-md-6 col-xl-4">
            <div class="card card-clean h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <span class="badge badge-gold">{{ $portfolio->category?->name ?? 'Karya' }}</span>
                        <span class="badge {{ $portfolio->status === 'public' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $portfolio->status === 'public' ? 'Publik' : 'Privat' }}</span>
                    </div>
                    <h2 class="h5 fw-bold mt-3">{{ $portfolio->title }}</h2>
                    <p class="text-muted-2 small">{{ Str::limit($portfolio->description, 140) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <span class="text-muted-2" style="font-size:.72rem;">{{ $portfolio->published_at?->translatedFormat('d M Y') ?? 'Belum dipublikasikan' }}</span>
                        @if($portfolio->status === 'public')<a href="{{ route('gallery.show', $portfolio) }}" class="small fw-semibold">Lihat publik <i class="bi bi-arrow-up-right"></i></a>@endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state"><i class="bi bi-collection"></i><div class="fw-bold text-dark">Portofolio masih kosong</div><div class="small mt-1">Tambahkan karya pertama Anda dan pilih apakah ingin dipublikasikan.</div></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $portfolios->links() }}</div>

<div class="modal fade" id="addPortfolio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0"><div><h2 class="h5 fw-bold mb-0">Tambah karya</h2><div class="text-muted-2 small">Hak cipta tetap pada pemilik karya.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="{{ route('portfolio.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul karya *</label><input name="title" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Kategori</label><select name="portfolio_category_id" class="form-select"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4" placeholder="Konteks, proses, dan pesan karya…"></textarea></div>
                    <div class="mb-0"><label class="form-label">Visibilitas *</label><select name="status" class="form-select"><option value="private">Privat — hanya saya</option><option value="public">Publik — dengan persetujuan saya</option></select><div class="text-muted-2 mt-1" style="font-size:.72rem;">Karya publik akan tampil di galeri setelah moderasi dosen.</div></div>
                </div>
                <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan karya</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
