@extends('layouts.public')

@section('title', 'Program')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-kicker mb-2">Program pembelajaran</div>
        <h1 class="section-title mb-2">Dari literasi menuju karya dan riset.</h1>
        <p class="text-muted-2 mb-5" style="max-width:620px;">Setiap mata kuliah menggabungkan materi, latihan menulis, diskusi, refleksi, dan penilaian yang dapat dipantau dalam satu ruang.</p>
        <div class="row g-4">
            @forelse($courses as $course)
                <div class="col-lg-4">
                    <div class="card card-clean card-lift h-100 p-3">
                        <div class="course-cover mb-3" style="height:160px;">
                            <div><div class="code">{{ $course->code }} · Semester {{ $course->semester }}</div><h3>{{ $course->name }}</h3></div>
                        </div>
                        <div class="card-body p-2 pt-0">
                            <p class="text-muted-2 small">{{ $course->description }}</p>
                            <div class="d-flex justify-content-between small mt-3 pt-3 border-top">
                                <span><i class="bi bi-journal me-1 text-purple"></i>{{ $course->credits }} SKS</span>
                                <span><i class="bi bi-people me-1 text-purple"></i>{{ $course->classes_count }} kelas</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="empty-state card card-clean"><i class="bi bi-journal"></i>Program sedang disiapkan.</div></div>
            @endforelse
        </div>
        <div class="card card-clean p-4 mt-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2 class="h5 fw-bold mb-1">Ingin masuk ke kelas?</h2>
                    <p class="text-muted-2 small mb-0">Gunakan akun mahasiswa dan kode enrollment yang diberikan dosen, atau hubungi pengelola program.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('login') }}" class="btn btn-brand">Masuk ke platform</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
