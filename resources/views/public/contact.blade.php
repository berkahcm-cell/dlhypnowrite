@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="section-kicker mb-2">Kontak</div>
                <h1 class="section-title mb-3">Mari terhubung.</h1>
                <p class="text-muted-2">Untuk pertanyaan mengenai program, kolaborasi penelitian, atau penggunaan platform, silakan hubungi pengelola.</p>
                <div class="card card-clean p-4 mt-4">
                    <div class="d-flex gap-3 mb-3">
                        <span class="mini-icon"><i class="bi bi-envelope"></i></span>
                        <div><div class="fw-bold small">Email</div><div class="text-muted-2 small">mimin@dlhypnowrite.test</div></div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <span class="mini-icon"><i class="bi bi-building"></i></span>
                        <div><div class="fw-bold small">Program Studi</div><div class="text-muted-2 small">Pendidikan Bahasa Indonesia</div></div>
                    </div>
                    <div class="d-flex gap-3">
                        <span class="mini-icon"><i class="bi bi-clock"></i></span>
                        <div><div class="fw-bold small">Waktu respons</div><div class="text-muted-2 small">Senin–Jumat, 08.00–16.00 WIB</div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card card-clean p-4 p-lg-5">
                    <h2 class="h5 fw-bold mb-1">Kirim pesan</h2>
                    <p class="text-muted-2 small mb-4">Formulir ini menyiapkan pesan melalui aplikasi email Anda.</p>
                    <form action="mailto:mimin@dlhypnowrite.test" method="get" enctype="text/plain">
                        <div class="mb-3"><label class="form-label" for="contact-name">Nama</label><input class="form-control" id="contact-name" name="name" required></div>
                        <div class="mb-3"><label class="form-label" for="contact-email">Email</label><input class="form-control" id="contact-email" type="email" name="email" required></div>
                        <div class="mb-3"><label class="form-label" for="contact-subject">Subjek</label><input class="form-control" id="contact-subject" name="subject" required></div>
                        <div class="mb-3"><label class="form-label" for="contact-body">Pesan</label><textarea class="form-control" id="contact-body" name="body" rows="5" required></textarea></div>
                        <button class="btn btn-brand w-100" type="submit">Buka aplikasi email <i class="bi bi-arrow-up-right ms-1"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
