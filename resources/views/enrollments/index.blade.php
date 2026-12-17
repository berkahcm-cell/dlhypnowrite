@extends('layouts.app')

@section('title', 'Kelola Mahasiswa — '.$class->name)
@section('page-heading', 'Kelola mahasiswa kelas')
@section('section', $class->course->name.' · '.$class->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Mata kuliah</a></li>
        <li class="breadcrumb-item"><a href="{{ route('courses.show', $class->course) }}">{{ $class->course->name }}</a></li>
        <li class="breadcrumb-item active">Mahasiswa</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">{{ $class->course->code }} · {{ $class->academicYear?->name ?? 'Tahun akademik' }}</div>
        <h1 class="page-title">Mahasiswa {{ $class->name }}</h1>
        <p class="text-muted-2 mb-0 small">{{ $enrollments->count() }} mahasiswa terdaftar · {{ $class->schedule ?: 'Jadwal menyusul' }}</p>
    </div>
    <a href="{{ route('courses.show', $class->course) }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali ke mata kuliah</a>
</div>

@if(session('import_errors') && count(session('import_errors')) > 0)
    <div class="alert alert-warning border-0 rounded-3">
        <div class="fw-bold small mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Catatan impor</div>
        <ul class="small mb-0 ps-3">
            @foreach(session('import_errors') as $importError)
                <li>{{ $importError }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card card-clean h-100">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-1"><i class="bi bi-person-plus me-2 text-purple"></i>Tambah mahasiswa</h2>
                <p class="text-muted-2 small">Masukkan email atau NIM mahasiswa yang sudah memiliki akun.</p>
                <form method="POST" action="{{ route('classes.students.store', $class) }}" class="row g-2">
                    @csrf
                    <div class="col-sm-8"><input name="identifier" class="form-control" value="{{ old('identifier') }}" placeholder="email atau NIM" required></div>
                    <div class="col-sm-4 d-grid"><button class="btn btn-brand">Tambahkan</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-clean h-100">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-1"><i class="bi bi-filetype-csv me-2 text-purple"></i>Impor CSV</h2>
                <p class="text-muted-2 small">Satu baris satu mahasiswa; cukup berisi email atau NIM. Baris header diabaikan.</p>
                <form method="POST" action="{{ route('classes.students.import', $class) }}" enctype="multipart/form-data" class="row g-2">
                    @csrf
                    <div class="col-sm-8"><input type="file" name="file" class="form-control" accept=".csv,.txt" required></div>
                    <div class="col-sm-4 d-grid"><button class="btn btn-soft">Impor</button></div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card card-clean data-card">
    <div class="card-body p-3 p-lg-4">
        <h2 class="h6 fw-bold mb-3">Daftar mahasiswa</h2>
        @if($enrollments->isEmpty())
            <div class="empty-state py-4"><i class="bi bi-people"></i>Belum ada mahasiswa terdaftar di kelas ini.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Mahasiswa</th><th>NIM</th><th>Email</th><th>Status</th><th>Terdaftar</th><th></th></tr></thead>
                    <tbody>
                    @foreach($enrollments as $enrollment)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <x-user-avatar :user="$enrollment->user" />
                                    <span class="fw-semibold small">{{ $enrollment->user->name }}</span>
                                </div>
                            </td>
                            <td class="small">{{ $enrollment->user->identifier ?: '—' }}</td>
                            <td class="small text-muted-2">{{ $enrollment->user->email }}</td>
                            <td><span class="badge {{ $enrollment->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $enrollment->status === 'active' ? 'Aktif' : ucfirst($enrollment->status) }}</span></td>
                            <td class="small text-muted-2">{{ $enrollment->enrolled_at?->translatedFormat('d M Y') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('classes.students.destroy', [$class, $enrollment]) }}" data-confirm="Keluarkan {{ $enrollment->user->name }} dari kelas ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger"><i class="bi bi-person-dash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
