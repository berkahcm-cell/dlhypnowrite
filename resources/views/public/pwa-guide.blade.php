@extends('layouts.public')

@section('title', 'Panduan Instalasi PWA')

@section('content')
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-kicker mb-2">Progressive Web App</div>
                <h1 class="section-title mb-2">Pasang dlhypnowrite di perangkat Anda.</h1>
                <p class="text-muted-2 mb-4">dlhypnowrite dapat dipasang langsung dari browser, tanpa toko aplikasi. Setelah dipasang, aplikasi berjalan dalam mode standalone dan dapat membuka halaman yang telah tersimpan saat offline.</p>

                <div class="card card-clean p-4 mb-3">
                    <h2 class="h6 fw-bold"><i class="bi bi-android2 me-2 text-purple"></i>Android · Chrome</h2>
                    <ol class="small text-muted-2 mb-0 mt-2">
                        <li>Buka situs dlhypnowrite di Chrome.</li>
                        <li>Ketuk ikon menu tiga titik, lalu pilih <strong>Instal aplikasi</strong> atau <strong>Tambahkan ke layar utama</strong>.</li>
                        <li>Konfirmasi instalasi dan buka aplikasi dari layar utama.</li>
                    </ol>
                </div>
                <div class="card card-clean p-4 mb-3">
                    <h2 class="h6 fw-bold"><i class="bi bi-apple me-2 text-purple"></i>iPhone / iPad · Safari</h2>
                    <ol class="small text-muted-2 mb-0 mt-2">
                        <li>Buka situs di Safari.</li>
                        <li>Ketuk tombol <strong>Bagikan</strong>, lalu pilih <strong>Add to Home Screen</strong>.</li>
                        <li>Ketuk <strong>Tambah</strong>. Aplikasi akan muncul di layar utama.</li>
                    </ol>
                    <div class="small text-muted-2 mt-2">Pada iOS, dukungan push notification bergantung pada versi sistem dan browser.</div>
                </div>
                <div class="card card-clean p-4 mb-3">
                    <h2 class="h6 fw-bold"><i class="bi bi-windows me-2 text-purple"></i>Windows / macOS · Chrome atau Edge</h2>
                    <ol class="small text-muted-2 mb-0 mt-2">
                        <li>Klik ikon instal di kanan address bar, atau buka menu browser.</li>
                        <li>Pilih <strong>Install dlhypnowrite</strong>.</li>
                        <li>Aplikasi akan terbuka di jendela tersendiri.</li>
                    </ol>
                </div>
                <div class="alert border-0 rounded-3" style="background:#f5f3ff; color:#5b21b6;">
                    <strong>Catatan keamanan.</strong> Data privat tidak disimpan di cache publik. Saat keluar, draft lokal pada perangkat dibersihkan. Pengumpulan tugas resmi dan perubahan nilai tetap memerlukan koneksi ke server.
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card card-clean p-4 text-center">
                    <div class="brand-mark mx-auto mb-3" style="width:76px;height:76px;border-radius:22px;font-size:2rem;">d<span>w</span></div>
                    <h2 class="h5 fw-bold">dlhypnowrite</h2>
                    <p class="text-muted-2 small">Learn • Focus • Create • Research • Innovate</p>
                    <button type="button" class="btn btn-brand w-100 js-install-pwa"><i class="bi bi-download me-1"></i> Instal aplikasi</button>
                    <div class="small text-muted-2 mt-3">Jika tombol tidak tersedia, gunakan menu browser sesuai panduan di samping.</div>
                    <hr>
                    <div class="text-start small d-grid gap-2">
                        <div><i class="bi bi-check2-circle text-success me-2"></i>Manifest & ikon aplikasi</div>
                        <div><i class="bi bi-check2-circle text-success me-2"></i>Service worker & offline fallback</div>
                        <div><i class="bi bi-check2-circle text-success me-2"></i>Penyimpanan draft lokal</div>
                        <div><i class="bi bi-check2-circle text-success me-2"></i>Status koneksi yang jelas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
