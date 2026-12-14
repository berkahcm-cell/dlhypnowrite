@extends('layouts.public')

@section('title', 'Tentang Dr Mimin Sahmini')

@section('content')
<section class="section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4">
                <div class="card card-clean p-4 text-center">
                    <div class="d-flex justify-content-center mb-3">
                        <x-user-avatar :user="$lecturer" :size="88" initials="MS" />
                    </div>
                    <h1 class="h4 fw-bold mb-1">Dr. Mimin Sahmini, M.Pd.</h1>
                    <p class="text-muted-2 small mb-3">Dosen · Peneliti · Pengembang Literasi Kreatif</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <span class="badge badge-soft">Hypno-Literacy</span>
                        <span class="badge badge-soft">Creative Writing</span>
                        <span class="badge badge-soft">Research</span>
                    </div>
                    <hr>
                    <div class="text-start small d-grid gap-2">
                        <div><i class="bi bi-building me-2 text-purple"></i>Pendidikan Bahasa Indonesia</div>
                        <div><i class="bi bi-envelope me-2 text-purple"></i>mimin@dlhypnowrite.test</div>
                        <div><i class="bi bi-geo-alt me-2 text-purple"></i>Indonesia</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="section-kicker mb-2">Profil</div>
                <h2 class="section-title mb-4">Menyiapkan ruang agar ide berani datang.</h2>
                <div class="prose">
                    <p>Dr. Mimin Sahmini adalah dosen dan peneliti di bidang pendidikan bahasa. Praktik pengajarannya berfokus pada penguatan literasi, kreativitas menulis, dan kesiapan belajar mahasiswa. Ia percaya bahwa kemampuan menulis bukan bakat yang terbentuk sekali, melainkan hasil dari kebiasaan kecil, perhatian yang terlatih, dan ruang yang aman untuk mencoba.</p>
                    <p>dlhypnowrite lahir dari kebutuhan untuk menyatukan berbagai aktivitas akademik yang selama ini tersebar: materi, diskusi, tugas, refleksi, portofolio, penelitian, publikasi, dan inovasi. Platform ini dirancang bukan untuk menggantikan proses belajar, tetapi untuk membuat proses itu lebih terlihat, terhubung, dan dapat dilanjutkan.</p>
                    <h3 class="h5 fw-bold mt-4">Pendekatan</h3>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><div class="card card-clean p-3 h-100"><div class="fw-bold"><i class="bi bi-compass me-2 text-purple"></i>Human-centered</div><p class="text-muted-2 small mb-0 mt-2">Belajar dimulai dari pengalaman, kesulitan, dan pertanyaan nyata mahasiswa.</p></div></div>
                        <div class="col-md-6"><div class="card card-clean p-3 h-100"><div class="fw-bold"><i class="bi bi-shield-check me-2 text-purple"></i>Etis & transparan</div><p class="text-muted-2 small mb-0 mt-2">Karya, data, dan proses penelitian dihormati sebagai milik pemiliknya.</p></div></div>
                        <div class="col-md-6"><div class="card card-clean p-3 h-100"><div class="fw-bold"><i class="bi bi-lightbulb me-2 text-purple"></i>Kreatif & reflektif</div><p class="text-muted-2 small mb-0 mt-2">Menulis dilatih sebagai cara berpikir, bukan hanya produk akhir.</p></div></div>
                        <div class="col-md-6"><div class="card card-clean p-3 h-100"><div class="fw-bold"><i class="bi bi-phone me-2 text-purple"></i>Fleksibel</div><p class="text-muted-2 small mb-0 mt-2">PWA mendukung akses yang lebih dekat dengan ritme kehidupan mahasiswa.</p></div></div>
                    </div>
                    <div class="alert border-0 rounded-3 mt-4 mb-0" style="background:#f5f3ff; color:#5b21b6;">
                        <i class="bi bi-info-circle me-2"></i>Modul hypno-literacy bersifat edukatif dan sukarela, bukan terapi atau layanan pengobatan. Pengguna dapat menghentikan audio kapan saja.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
