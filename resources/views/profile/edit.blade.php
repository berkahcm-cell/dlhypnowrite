@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil saya')
@section('section', 'Akun')

@section('content')
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card card-clean p-4 text-center">
            <div class="d-flex justify-content-center mb-3">
                <x-user-avatar :user="$user" :size="88" />
            </div>
            <h1 class="h5 fw-bold mb-1">{{ $user->name }}</h1>
            <div class="text-muted-2 small">{{ $user->role->label() }} · {{ $user->program ?: 'Program belum diisi' }}</div>
            <div class="badge badge-soft mt-3">{{ $user->identifier ?: 'ID belum diisi' }}</div>
            <hr>
            <div class="small text-muted-2 text-start d-grid gap-2">
                <div><i class="bi bi-envelope me-2 text-purple"></i>{{ $user->email }}</div>
                <div><i class="bi bi-telephone me-2 text-purple"></i>{{ $user->phone ?: 'Nomor belum diisi' }}</div>
                <div><i class="bi bi-clock-history me-2 text-purple"></i>Masuk terakhir {{ $user->last_login_at?->diffForHumans() ?? '—' }}</div>
            </div>
            <hr>
            <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="text-start">
                @csrf
                @method('PUT')
                <label class="form-label" for="photo">Foto profil</label>
                <input type="file" id="photo" name="photo" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" required>
                <div class="text-muted-2 mt-1" style="font-size:.72rem;">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                <button type="submit" class="btn btn-soft btn-sm w-100 mt-2"><i class="bi bi-upload me-1"></i>Unggah foto</button>
            </form>
            @if($user->avatar_path)
                <form method="POST" action="{{ route('profile.photo.destroy') }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0" data-confirm="Hapus foto profil?">Hapus foto</button>
                </form>
            @endif
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-1">Biodata</h2>
                <p class="text-muted-2 small mb-4">Informasi ini membantu dosen dan mahasiswa saling mengenal dalam konteks akademik.</p>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nama lengkap</label><input name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
                        <div class="col-md-6"><label class="form-label">NIM / NIDN</label><input name="identifier" class="form-control" value="{{ old('identifier', $user->identifier) }}"></div>
                        <div class="col-md-6"><label class="form-label">Nomor telepon</label><input name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
                        <div class="col-md-6"><label class="form-label">Program studi</label><input name="program" class="form-control" value="{{ old('program', $user->program) }}"></div>
                        <div class="col-12"><label class="form-label">Bio singkat</label><textarea name="bio" class="form-control" rows="5" placeholder="Minat, fokus studi, atau hal yang ingin Anda bagikan…">{{ old('bio', $user->bio) }}</textarea></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <span class="text-muted-2 small"><i class="bi bi-shield-check me-1"></i>Data pribadi tidak ditampilkan ke publik.</span>
                        <button class="btn btn-brand">Simpan perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
