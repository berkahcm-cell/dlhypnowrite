@extends('layouts.public')

@section('title', 'Belajar, Fokus, Berkarya')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="eyebrow mb-3"><i class="bi bi-stars"></i> Digital learning · Research · PWA</div>
                <h1>Ruang belajar untuk<br><em>pikiran yang berkarya.</em></h1>
                <p class="hero-copy mt-4">dlhypnowrite memadukan pembelajaran digital, hypno-literacy, menulis kreatif, penelitian, dan inovasi dalam satu pengalaman yang dapat Anda pasang di perangkat.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-brand px-4 py-3">
                        {{ auth()->check() ? 'Masuk ke ruang belajar' : 'Mulai belajar' }} <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('program') }}" class="btn btn-outline-brand px-3 py-3">Jelajahi program</a>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-4 mt-4 pt-2">
                    <div class="d-flex align-items-center gap-2"><span class="mini-icon"><i class="bi bi-shield-check"></i></span><span class="small text-muted-2">Konten edukatif<br><strong class="text-dark">dan sukarela</strong></span></div>
                    <div class="d-flex align-items-center gap-2"><span class="mini-icon"><i class="bi bi-wifi-off"></i></span><span class="small text-muted-2">Dapat dipasang<br><strong class="text-dark">& akses offline</strong></span></div>
                    <div class="d-flex align-items-center gap-2"><span class="mini-icon"><i class="bi bi-mortarboard"></i></span><span class="small text-muted-2">Terhubung dengan<br><strong class="text-dark">riset & publikasi</strong></span></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="d-flex align-items-center justify-content-between px-2 pt-2 pb-1">
                        <div>
                            <div class="fw-bold">Lima pilar belajar</div>
                            <div class="text-muted-2" style="font-size:.76rem;">Satu ekosistem, banyak cara bertumbuh.</div>
                        </div>
                        <span class="badge badge-gold">v2.1</span>
                    </div>
                    <div class="p-1">
                        <div class="pillar"><span class="pillar-icon"><i class="bi bi-journal-bookmark"></i></span><div><strong>Digital Learning</strong><small>Materi, kelas, tugas, diskusi, dan penilaian.</small></div></div>
                        <div class="pillar"><span class="pillar-icon"><i class="bi bi-soundwave"></i></span><div><strong>Hypno-Literacy</strong><small>Latihan fokus dan kesiapan menulis yang menenangkan.</small></div></div>
                        <div class="pillar"><span class="pillar-icon"><i class="bi bi-pen"></i></span><div><strong>Creative Writing</strong><small>Editor, draft, versi, feedback, dan portofolio karya.</small></div></div>
                        <div class="pillar"><span class="pillar-icon"><i class="bi bi-search"></i></span><div><strong>Research</strong><small>Ide, proposal, referensi, proyek, data, dan publikasi.</small></div></div>
                        <div class="pillar"><span class="pillar-icon"><i class="bi bi-phone"></i></span><div><strong>Progressive Web App</strong><small>Instal, baca offline, dan lanjutkan draft kapan saja.</small></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="section-kicker mb-2">Mata kuliah</div>
                <h2 class="section-title mb-1">Belajar dari praktik, bukan hanya teori.</h2>
                <p class="text-muted-2 mb-0">Kelas yang dirancang untuk melatih kepekaan, struktur, dan keberanian berkarya.</p>
            </div>
            <a href="{{ route('program') }}" class="btn btn-soft">Lihat semua program <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @forelse($courses as $course)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-clean card-lift h-100 overflow-hidden">
                        <div class="card-body p-3">
                            <div class="course-cover mb-3">
                                <div>
                                    <div class="code">{{ $course->code }} · {{ $course->credits }} SKS</div>
                                    <h3>{{ $course->name }}</h3>
                                </div>
                            </div>
                            <p class="text-muted-2 small mb-3">{{ Str::limit($course->description, 110) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted-2"><i class="bi bi-person me-1"></i>{{ $course->lecturer->name }}</span>
                                <span class="badge badge-soft">{{ $course->classes_count }} kelas</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="empty-state card card-clean"><i class="bi bi-journal"></i>Belum ada mata kuliah yang dipublikasikan.</div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="section-tight">
    <div class="container">
        <div class="hero-mini p-4 p-lg-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="section-kicker mb-2">PWA · Learn anywhere</div>
                    <h2 class="section-title mb-2">Bawa ruang belajar Anda ke mana saja.</h2>
                    <p class="text-muted-2 mb-3">Pasang dlhypnowrite di ponsel atau desktop. Materi yang telah dibuka dapat diakses saat koneksi terbatas, dan draft tulisan tersimpan lokal sebelum disinkronkan.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-brand js-install-pwa d-none"><i class="bi bi-download me-1"></i> Instal aplikasi</button>
                        <a href="{{ route('pwa.guide') }}" class="btn btn-outline-brand">Cara memasang</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-2">
                        <div class="col-6"><div class="card card-clean p-3 h-100"><i class="bi bi-phone text-purple fs-4"></i><div class="fw-bold small mt-2">Standalone</div><div class="text-muted-2" style="font-size:.75rem;">Pengalaman seperti aplikasi native.</div></div></div>
                        <div class="col-6"><div class="card card-clean p-3 h-100"><i class="bi bi-cloud-check text-purple fs-4"></i><div class="fw-bold small mt-2">Sinkronisasi</div><div class="text-muted-2" style="font-size:.75rem;">Draft aman, konflik tidak menimpa otomatis.</div></div></div>
                        <div class="col-6"><div class="card card-clean p-3 h-100"><i class="bi bi-wifi-off text-purple fs-4"></i><div class="fw-bold small mt-2">Offline</div><div class="text-muted-2" style="font-size:.75rem;">Halaman dan materi tersimpan tetap terbuka.</div></div></div>
                        <div class="col-6"><div class="card card-clean p-3 h-100"><i class="bi bi-bell text-purple fs-4"></i><div class="fw-bold small mt-2">Notifikasi</div><div class="text-muted-2" style="font-size:.75rem;">Pengingat opsional dengan izin pengguna.</div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="section-kicker mb-2">Galeri karya</div>
                <h2 class="section-title mb-1">Karya yang tumbuh dari proses.</h2>
                <p class="text-muted-2 mb-0">Karya mahasiswa dipublikasikan hanya dengan persetujuan pemiliknya.</p>
            </div>
            <a href="{{ route('gallery') }}" class="btn btn-soft">Jelajahi galeri <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @forelse($portfolios as $portfolio)
                <div class="col-md-4">
                    <a href="{{ route('gallery.show', $portfolio) }}" class="card card-clean card-lift h-100 text-dark">
                        <div class="card-body">
                            <span class="badge badge-gold mb-3">{{ $portfolio->category?->name ?? 'Karya' }}</span>
                            <h3 class="h5 fw-bold">{{ $portfolio->title }}</h3>
                            <p class="text-muted-2 small">{{ Str::limit($portfolio->description, 130) }}</p>
                            <div class="d-flex align-items-center gap-2 mt-3">
                                <x-user-avatar :user="$portfolio->user" />
                                <div class="small"><div class="fw-semibold">{{ $portfolio->user->name }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $portfolio->published_at?->translatedFormat('d M Y') }}</div></div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="empty-state card card-clean"><i class="bi bi-collection"></i>Karya publik akan tampil di sini setelah mendapat persetujuan mahasiswa.</div></div>
            @endforelse
        </div>
    </div>
</section>

@if($upcomingEvents->isNotEmpty())
<section class="section-tight">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="section-kicker mb-2">Agenda</div>
                <h2 class="section-title mb-1">Workshop & seminar terdekat.</h2>
                <p class="text-muted-2 mb-0">Ruang belajar untuk berlatih, berdiskusi, dan berjejaring.</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-soft">Lihat semua agenda <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @foreach($upcomingEvents as $event)
                <div class="col-md-6 col-xl-4">
                    @include('events.partials.card', ['event' => $event])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section-tight pb-5">
    <div class="container">
        <div class="card border-0 rounded-4 text-white overflow-hidden" style="background: linear-gradient(135deg,#2e1065,#5b21b6);">
            <div class="card-body p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="text-uppercase small fw-bold mb-2" style="color:#f4d77a; letter-spacing:.1em;">Mulai dari satu langkah</div>
                        <h2 class="fw-bold mb-2" style="letter-spacing:-.03em;">Fokus hari ini, karya untuk masa depan.</h2>
                        <p class="mb-0" style="color:#ddd6fe;">Masuk untuk mengakses kelas, tugas, refleksi, dan ruang penelitian Anda.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('login') }}" class="btn btn-gold px-4 py-3">Masuk ke platform <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
