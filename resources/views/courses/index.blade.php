@extends('layouts.app')

@section('title', 'Mata Kuliah')
@section('page-heading', 'Mata Kuliah')
@section('section', 'Pembelajaran')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="page-title">Mata kuliah</h1>
        <p class="text-muted-2 mb-0 small">{{ auth()->user()->isStudent() ? 'Kelas yang Anda ikuti beserta materi dan tugasnya.' : 'Kelola kelas, materi, tugas, dan diskusi dari setiap mata kuliah.' }}</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge badge-soft align-self-center">{{ $courses->total() }} mata kuliah</span>
    </div>
</div>

<div class="row g-4">
    @forelse($courses as $course)
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('courses.show', $course) }}" class="card card-clean card-lift h-100 text-dark">
                <div class="card-body p-3">
                    <div class="course-cover mb-3">
                        <div>
                            <div class="code">{{ $course->code }} · {{ $course->credits }} SKS</div>
                            <h2 class="h5">{{ $course->name }}</h2>
                        </div>
                    </div>
                    <p class="text-muted-2 small mb-3">{{ Str::limit($course->description, 110) }}</p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="small text-muted-2"><i class="bi bi-person me-1"></i>{{ $course->lecturer->name }}</span>
                        <span class="badge badge-soft">{{ $course->classes_count }} kelas</span>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-clean empty-state">
                <i class="bi bi-journal-bookmark"></i>
                <div class="fw-bold text-dark">{{ auth()->user()->isStudent() ? 'Belum ada kelas yang diikuti' : 'Belum ada mata kuliah' }}</div>
                <div class="small mt-1">{{ auth()->user()->isStudent() ? 'Hubungi dosen untuk mendapatkan akses kelas.' : 'Tambahkan mata kuliah melalui panel admin.' }}</div>
            </div>
        </div>
    @endforelse
</div>
<div class="mt-4">{{ $courses->links() }}</div>
@endsection
