@extends('layouts.app')

@section('title', 'Innovation Center')
@section('page-heading', 'Innovation Center')
@section('section', 'Riset & inovasi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Innovation center</div>
        <h1 class="page-title">Inovasi</h1>
        <p class="text-muted-2 mb-0 small">Kumpulkan ide, prototipe, dan capaian HKI. Setiap inovasi dapat dikembangkan menjadi proyek atau publikasi.</p>
    </div>
    <button class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#addInnovation"><i class="bi bi-plus-lg me-1"></i>Tambah inovasi</button>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('research.innovations.index') }}" class="btn btn-sm {{ $status === null ? 'btn-brand' : 'btn-outline-brand' }}">Semua</a>
    @foreach($statuses as $key => $label)
        <a href="{{ route('research.innovations.index', ['status' => $key]) }}" class="btn btn-sm {{ $status === $key ? 'btn-brand' : 'btn-outline-brand' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="row g-4">
    @forelse($innovations as $innovation)
        @php($canManage = auth()->user()->isAdmin() || $innovation->user_id === auth()->id())
        <div class="col-lg-6">
            <div class="card card-clean h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <span class="badge text-bg-{{ $innovation->statusBadge() }}">{{ $innovation->statusLabel() }}</span>
                        <span class="text-muted-2" style="font-size:.72rem;"><i class="bi bi-person me-1"></i>{{ $innovation->user?->name ?? '—' }}</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">{{ $innovation->title }}</h2>
                    @if($innovation->problem)<div class="small text-muted-2 mb-2"><strong>Masalah:</strong> {{ Str::limit($innovation->problem, 160) }}</div>@endif
                    @if($innovation->solution)<div class="small text-muted-2 mb-2"><strong>Solusi:</strong> {{ Str::limit($innovation->solution, 160) }}</div>@endif
                    @if($innovation->target_users)<div class="small mb-2"><i class="bi bi-people me-1 text-purple"></i>{{ $innovation->target_users }}</div>@endif
                    @if($innovation->hki_number)<div class="small mb-2"><i class="bi bi-patch-check me-1 text-purple"></i>HKI: <strong>{{ $innovation->hki_number }}</strong></div>@endif
                    @if($innovation->potential)<div class="small text-muted-2 mb-3"><strong>Potensi:</strong> {{ Str::limit($innovation->potential, 160) }}</div>@endif
                    @if($canManage)
                        <div class="d-flex gap-2 align-items-center">
                            <button class="btn btn-soft btn-sm" data-bs-toggle="modal" data-bs-target="#editInnovation-{{ $innovation->id }}"><i class="bi bi-pencil me-1"></i>Edit</button>
                            <form method="POST" action="{{ route('research.innovations.destroy', $innovation) }}" data-confirm="Hapus inovasi {{ $innovation->title }}?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link btn-sm text-danger text-decoration-none p-0"><i class="bi bi-trash me-1"></i>Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state py-5"><i class="bi bi-lightbulb"></i>Belum ada inovasi pada filter ini.</div></div>
    @endforelse
</div>

<div class="modal fade" id="addInnovation" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0"><div><h2 class="h5 fw-bold mb-0">Tambah inovasi</h2><div class="text-muted-2 small">Mulai dari ide; status dapat diperbarui saat berkembang.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="{{ route('research.innovations.store') }}">
                @csrf
                <div class="modal-body">
                    @include('research.innovations.partials.form', ['innovation' => null, 'prefix' => 'new'])
                </div>
                <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan inovasi</button></div>
            </form>
        </div>
    </div>
</div>

@foreach($innovations as $innovation)
    @if(auth()->user()->isAdmin() || $innovation->user_id === auth()->id())
        <div class="modal fade" id="editInnovation-{{ $innovation->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4">
                    <div class="modal-header border-0"><div><h2 class="h5 fw-bold mb-0">Edit inovasi</h2><div class="text-muted-2 small">{{ $innovation->title }}</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <form method="POST" action="{{ route('research.innovations.update', $innovation) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            @include('research.innovations.partials.form', ['innovation' => $innovation, 'prefix' => 'edit-'.$innovation->id])
                        </div>
                        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan perubahan</button></div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
