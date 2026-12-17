@extends('layouts.app')

@section('title', 'Peluang Riset')
@section('page-heading', 'Peluang riset')
@section('section', 'Riset & inovasi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Opportunity center</div>
        <h1 class="page-title">Peluang riset</h1>
        <p class="text-muted-2 mb-0 small">Hibah, kompetisi, seminar, workshop, call for papers, dan beasiswa. Verifikasi selalu sumber resminya.</p>
    </div>
    @if(auth()->user()->isLecturer() || auth()->user()->isAdmin())
        <button class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#addOpportunity"><i class="bi bi-plus-lg me-1"></i>Tambah peluang</button>
    @endif
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('research.opportunities.index') }}" class="btn btn-sm {{ $type === null ? 'btn-brand' : 'btn-outline-brand' }}">Semua</a>
    @foreach($types as $key => $label)
        <a href="{{ route('research.opportunities.index', ['type' => $key]) }}" class="btn btn-sm {{ $type === $key ? 'btn-brand' : 'btn-outline-brand' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="row g-4">
    @forelse($opportunities as $opportunity)
        @php($canEdit = auth()->user()->isAdmin() || $opportunity->created_by === auth()->id())
        @php($canVerify = auth()->user()->isLecturer() || auth()->user()->isAdmin())
        <div class="col-lg-6">
            <div class="card card-clean h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <span class="badge text-bg-{{ $opportunity->typeBadge() }}">{{ $opportunity->typeLabel() }}</span>
                        @if($opportunity->verified_at)
                            <span class="badge text-bg-success"><i class="bi bi-patch-check me-1"></i>Terverifikasi</span>
                        @else
                            <span class="badge text-bg-secondary">Belum diverifikasi</span>
                        @endif
                    </div>
                    <h2 class="h5 fw-bold mb-2">{{ $opportunity->title }}</h2>
                    <div class="small text-muted-2 mb-2"><i class="bi bi-building me-1 text-purple"></i>{{ $opportunity->organizer ?: 'Penyelenggara belum dicantumkan' }}</div>
                    @if($opportunity->deadline)
                        <div class="small mb-2 {{ $opportunity->deadline->isPast() ? 'text-danger' : 'text-muted-2' }}">
                            <i class="bi bi-calendar-event me-1"></i>Tenggat {{ $opportunity->deadline->translatedFormat('d F Y') }} @if($opportunity->deadline->isFuture()) ({{ $opportunity->deadline->diffForHumans() }}) @else (sudah lewat) @endif
                        </div>
                    @endif
                    @if($opportunity->description)<div class="small text-muted-2 mb-2">{{ Str::limit($opportunity->description, 200) }}</div>@endif
                    @if($opportunity->requirements)<div class="small mb-3"><strong>Persyaratan:</strong> {{ Str::limit($opportunity->requirements, 170) }}</div>@endif
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        @if($opportunity->source_url)
                            <a href="{{ $opportunity->source_url }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>Sumber</a>
                        @endif
                        @if($canVerify && ! $opportunity->verified_at)
                            <form method="POST" action="{{ route('research.opportunities.verify', $opportunity) }}">
                                @csrf
                                <button class="btn btn-soft btn-sm"><i class="bi bi-patch-check me-1"></i>Verifikasi</button>
                            </form>
                        @endif
                        @if($canEdit)
                            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#editOpportunity-{{ $opportunity->id }}"><i class="bi bi-pencil me-1"></i>Edit</button>
                            <form method="POST" action="{{ route('research.opportunities.destroy', $opportunity) }}" data-confirm="Hapus peluang {{ $opportunity->title }}?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link btn-sm text-danger text-decoration-none p-0"><i class="bi bi-trash me-1"></i>Hapus</button>
                            </form>
                        @endif
                    </div>
                    <div class="text-muted-2 mt-3" style="font-size:.7rem;">Ditambahkan oleh {{ $opportunity->creator?->name ?? '—' }}</div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-clean empty-state py-5"><i class="bi bi-trophy"></i>Belum ada peluang pada filter ini.</div></div>
    @endforelse
</div>

@if(auth()->user()->isLecturer() || auth()->user()->isAdmin())
    <div class="modal fade" id="addOpportunity" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header border-0"><div><h2 class="h5 fw-bold mb-0">Tambah peluang</h2><div class="text-muted-2 small">Sertakan URL sumber agar dapat diverifikasi.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form method="POST" action="{{ route('research.opportunities.store') }}">
                    @csrf
                    <div class="modal-body">
                        @include('research.opportunities.partials.form', ['opportunity' => null, 'prefix' => 'new'])
                    </div>
                    <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan peluang</button></div>
                </form>
            </div>
        </div>
    </div>
@endif

@foreach($opportunities as $opportunity)
    @if(auth()->user()->isAdmin() || $opportunity->created_by === auth()->id())
        <div class="modal fade" id="editOpportunity-{{ $opportunity->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4">
                    <div class="modal-header border-0"><div><h2 class="h5 fw-bold mb-0">Edit peluang</h2><div class="text-muted-2 small">{{ $opportunity->title }}</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <form method="POST" action="{{ route('research.opportunities.update', $opportunity) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            @include('research.opportunities.partials.form', ['opportunity' => $opportunity, 'prefix' => 'edit-'.$opportunity->id])
                        </div>
                        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan perubahan</button></div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
