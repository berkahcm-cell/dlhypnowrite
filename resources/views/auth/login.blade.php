@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="mb-4">
    <div class="section-kicker mb-2">Selamat datang kembali</div>
    <h1 class="h2 fw-bold mb-1" style="letter-spacing:-.035em;">Masuk ke ruang belajar.</h1>
    <p class="text-muted-2 small mb-0">Gunakan akun dosen atau mahasiswa Anda.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-3 small">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted-2"></i></span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control border-start-0 @error('email') is-invalid @enderror" placeholder="nama@kampus.ac.id" required autofocus autocomplete="email">
        </div>
    </div>
    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label for="password" class="form-label">Kata sandi</label>
        </div>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted-2"></i></span>
            <input id="password" type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required autocomplete="current-password">
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small text-muted-2" for="remember">Ingat saya</label>
        </div>
        <span class="small text-muted-2">Lupa kata sandi? Hubungi admin.</span>
    </div>
    <button type="submit" class="btn btn-brand w-100 py-3">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
</form>

<div class="card border-0 rounded-3 mt-4" style="background:#f8f7fc;">
    <div class="card-body p-3">
        <div class="fw-bold small mb-2"><i class="bi bi-info-circle me-1 text-purple"></i>Akun demo</div>
        <div class="small text-muted-2 d-grid gap-1">
            <div><strong>Dosen:</strong> mimin@dlhypnowrite.test</div>
            <div><strong>Mahasiswa:</strong> alya@dlhypnowrite.test</div>
            <div><strong>Kata sandi:</strong> password</div>
        </div>
    </div>
</div>

<p class="text-center small text-muted-2 mt-4 mb-0">Dengan masuk, Anda menyetujui penggunaan data sesuai kebijakan privasi pembelajaran.</p>
@endsection
