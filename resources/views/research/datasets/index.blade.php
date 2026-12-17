@extends('layouts.app')

@section('title', 'Repositori Dataset')
@section('page-heading', 'Repositori dataset')
@section('section', 'Riset & inovasi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Data repository</div>
        <h1 class="page-title">Repositori dataset</h1>
        <p class="text-muted-2 mb-0 small">Unggah dan bagikan data penelitian dengan kontrol akses. Setiap unggahan dan unduhan tercatat di audit log.</p>
    </div>
    <span class="badge badge-soft">{{ $datasets->count() }} dataset dapat diakses</span>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-1"><i class="bi bi-cloud-arrow-up me-2 text-purple"></i>Unggah dataset</h2>
                <p class="text-muted-2 small">Maksimal 20 MB per file. Gunakan data yang berhak Anda bagikan.</p>
                <form method="POST" action="{{ route('research.datasets.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul dataset *</label>
                        <input class="form-control" id="title" name="title" value="{{ old('title') }}" required maxlength="200" placeholder="Contoh: Korpus Cerpen Mahasiswa 2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="research_project_id">Proyek penelitian</label>
                        <select class="form-select" id="research_project_id" name="research_project_id">
                            <option value="">— Tanpa proyek —</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" @selected((string) old('research_project_id') === (string) $project->id)>{{ Str::limit($project->title, 58) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3" maxlength="5000" placeholder="Isi, cakupan, dan catatan penggunaan data…">{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-7"><label class="form-label" for="category">Kategori</label><input class="form-control" id="category" name="category" value="{{ old('category') }}" placeholder="Korpus, survei…"></div>
                        <div class="col-5"><label class="form-label" for="year">Tahun</label><input class="form-control" id="year" name="year" type="number" min="1900" max="2100" value="{{ old('year') }}"></div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6"><label class="form-label" for="source">Sumber</label><input class="form-control" id="source" name="source" value="{{ old('source') }}" placeholder="Primer, sekunder…"></div>
                        <div class="col-md-6"><label class="form-label" for="method">Metode</label><input class="form-control" id="method" name="method" value="{{ old('method') }}" placeholder="Survei, observasi…"></div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="license">Lisensi</label>
                            <input class="form-control" id="license" name="license" value="{{ old('license', 'private') }}" placeholder="CC BY 4.0 / private">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="access_level">Akses *</label>
                            <select class="form-select" id="access_level" name="access_level" required>
                                <option value="private" @selected(old('access_level', 'private') === 'private')>Privat</option>
                                <option value="restricted" @selected(old('access_level') === 'restricted')>Terbatas</option>
                                <option value="public" @selected(old('access_level') === 'public')>Publik</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="file">File dataset *</label>
                        <input class="form-control" id="file" name="file" type="file" accept=".csv,.txt,.json,.pdf,.doc,.docx,.xls,.xlsx,.zip" required>
                        <div class="text-muted-2 mt-1" style="font-size:.72rem;">CSV, TXT, JSON, PDF, DOC/DOCX, XLS/XLSX, atau ZIP.</div>
                    </div>
                    <button class="btn btn-brand w-100"><i class="bi bi-upload me-1"></i>Unggah dataset</button>
                </form>
                <div class="small text-muted-2 mt-3">
                    <div class="fw-bold mb-1">Aturan akses</div>
                    <div><i class="bi bi-lock me-1"></i><strong>Privat:</strong> pemilik dan admin.</div>
                    <div><i class="bi bi-people me-1"></i><strong>Terbatas:</strong> anggota proyek dan dosen.</div>
                    <div><i class="bi bi-globe me-1"></i><strong>Publik:</strong> seluruh pengguna terautentikasi.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Dataset</h2>
                @forelse($datasets as $dataset)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <span class="badge text-bg-{{ $dataset->accessBadge() }}">{{ $dataset->accessLabel() }}</span>
                                    @if($dataset->category)<span class="badge badge-soft">{{ $dataset->category }}</span>@endif
                                    @if($dataset->year)<span class="badge badge-gold">{{ $dataset->year }}</span>@endif
                                </div>
                                <div class="fw-bold">{{ $dataset->title }}</div>
                                @if($dataset->description)<div class="text-muted-2 small mt-1">{{ Str::limit($dataset->description, 180) }}</div>@endif
                                <div class="text-muted-2 mt-2" style="font-size:.72rem;">
                                    <i class="bi bi-person me-1"></i>{{ $dataset->owner?->name ?? '—' }}
                                    @if($dataset->project) · <i class="bi bi-diagram-3 me-1"></i>{{ $dataset->project->title }}@endif
                                    @if($dataset->source) · <i class="bi bi-database me-1"></i>{{ $dataset->source }}@endif
                                    @if($dataset->license) · <i class="bi bi-shield me-1"></i>{{ $dataset->license }}@endif
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                @if($dataset->file_path)
                                    <a href="{{ route('research.datasets.download', $dataset) }}" class="btn btn-soft btn-sm"><i class="bi bi-download me-1"></i>Unduh</a>
                                @else
                                    <span class="btn btn-light btn-sm disabled">File belum ada</span>
                                @endif
                                @if(auth()->user()->isAdmin() || $dataset->owner_id === auth()->id())
                                    <form method="POST" action="{{ route('research.datasets.destroy', $dataset) }}" data-confirm="Hapus dataset {{ $dataset->title }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-light btn-sm text-danger w-100"><i class="bi bi-trash me-1"></i>Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state py-5"><i class="bi bi-database"></i>Belum ada dataset yang dapat Anda akses. Unggah dataset pertama melalui formulir di samping.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
