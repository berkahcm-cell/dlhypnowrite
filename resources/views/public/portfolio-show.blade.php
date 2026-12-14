@extends('layouts.public')

@section('title', $portfolio->title)

@section('content')
<section class="section">
    <div class="container" style="max-width:880px;">
        <a href="{{ route('gallery') }}" class="small text-muted-2"><i class="bi bi-arrow-left me-1"></i>Kembali ke galeri</a>
        <div class="card card-clean p-4 p-lg-5 mt-3">
            <span class="badge badge-gold align-self-start mb-3">{{ $portfolio->category?->name ?? 'Karya' }}</span>
            <h1 class="fw-bold" style="letter-spacing:-.035em;">{{ $portfolio->title }}</h1>
            <div class="d-flex align-items-center gap-2 mb-4">
                <x-user-avatar :user="$portfolio->user" />
                <div class="small"><div class="fw-semibold">{{ $portfolio->user->name }}</div><div class="text-muted-2">{{ $portfolio->published_at?->translatedFormat('d F Y') }}</div></div>
            </div>
            <div class="prose">
                {!! nl2br(e($portfolio->description)) !!}
            </div>
        </div>
    </div>
</section>
@endsection
