@extends('layouts.public')

@section('title', 'Galeri Karya')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-kicker mb-2">Galeri karya</div>
        <h1 class="section-title mb-2">Karya mahasiswa, dengan izin pemiliknya.</h1>
        <p class="text-muted-2 mb-5" style="max-width:650px;">Setiap karya yang tampil telah dipilih untuk dipublikasikan. Hak cipta tetap berada pada penulis.</p>
        <div class="row g-4">
            @forelse($portfolios as $portfolio)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('gallery.show', $portfolio) }}" class="card card-clean card-lift h-100 text-dark">
                        <div class="card-body">
                            <span class="badge badge-gold mb-3">{{ $portfolio->category?->name ?? 'Karya' }}</span>
                            @if($portfolio->is_featured)<span class="badge badge-soft mb-3 ms-1"><i class="bi bi-star-fill me-1"></i>Unggulan</span>@endif
                            <h2 class="h5 fw-bold">{{ $portfolio->title }}</h2>
                            <p class="text-muted-2 small">{{ Str::limit($portfolio->description, 150) }}</p>
                            <div class="d-flex align-items-center gap-2 mt-3">
                                <x-user-avatar :user="$portfolio->user" />
                                <div class="small"><div class="fw-semibold">{{ $portfolio->user->name }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $portfolio->published_at?->translatedFormat('d M Y') }}</div></div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="empty-state card card-clean"><i class="bi bi-collection"></i>Belum ada karya publik.</div></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $portfolios->links() }}</div>
    </div>
</section>
@endsection
