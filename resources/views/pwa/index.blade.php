@extends('layouts.app')

@section('title', 'PWA & Perangkat')
@section('page-heading', 'PWA & perangkat')
@section('section', 'Aplikasi')

@section('content')
<div class="row g-4">
    <div class="col-xl-7">
        <div class="card card-clean mb-4" style="background:linear-gradient(135deg,#2e1065,#5b21b6); color:#fff;">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-bold mb-2" style="color:#f4d77a; letter-spacing:.08em;">Progressive Web App</div>
                        <h1 class="h3 fw-bold">Bawa dlhypnowrite ke perangkat Anda.</h1>
                        <p class="mb-3" style="color:#ddd6fe;">Instal untuk akses layar penuh, simpan materi, dan lanjutkan draft saat koneksi terbatas.</p>
                    </div>
                    <i class="bi bi-phone fs-1" style="color:#c4b5fd;"></i>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-light fw-bold js-install-pwa"><i class="bi bi-download me-1"></i>Instal aplikasi</button>
                    <button class="btn btn-outline-light js-register-device"><i class="bi bi-bell me-1"></i>Daftarkan perangkat ini</button>
                    <a href="{{ route('pwa.guide') }}" class="btn btn-link text-white">Panduan <i class="bi bi-arrow-up-right"></i></a>
                </div>
                <div class="small mt-3" data-device-status style="color:#c4b5fd;">Status perangkat belum didaftarkan pada sesi ini.</div>
            </div>
        </div>

        <div class="card card-clean mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div><h2 class="h6 fw-bold mb-0">Perangkat terdaftar</h2><div class="text-muted-2" style="font-size:.74rem;">Satu akun dapat digunakan pada beberapa perangkat.</div></div>
                    <i class="bi bi-laptop text-purple fs-5"></i>
                </div>
                @forelse($devices as $device)
                    <div class="list-item">
                        <span class="mini-icon"><i class="bi bi-phone"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small">{{ $device->name ?: 'Perangkat' }}</div>
                            <div class="text-muted-2" style="font-size:.72rem;">{{ $device->browser }} · terakhir aktif {{ $device->last_seen_at?->diffForHumans() }}</div>
                        </div>
                        <span class="badge {{ $device->is_active ? 'text-bg-success' : 'text-bg-secondary' }} align-self-center">{{ $device->is_active ? 'Aktif' : 'Dicabut' }}</span>
                        @if($device->is_active)
                            <form method="POST" action="{{ route('pwa.devices.unregister', $device) }}" class="js-device-delete">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light" title="Cabut perangkat"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-phone"></i>Belum ada perangkat terdaftar. Klik "Daftarkan perangkat ini".</div>
                @endforelse
            </div>
        </div>

        <div class="card card-clean">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div><h2 class="h6 fw-bold mb-0">Log sinkronisasi</h2><div class="text-muted-2" style="font-size:.74rem;">Aktivitas draft offline terbaru.</div></div>
                    <i class="bi bi-arrow-repeat text-purple fs-5"></i>
                </div>
                @forelse($syncLogs as $log)
                    <div class="list-item">
                        <span class="mini-icon"><i class="bi bi-{{ $log->status === 'synced' ? 'check2' : 'exclamation' }}"></i></span>
                        <div class="flex-grow-1"><div class="fw-semibold small">{{ ucfirst($log->action) }} · {{ $log->entity_type }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ $log->message ?: 'Tanpa keterangan' }} · {{ $log->created_at->diffForHumans() }}</div></div>
                        <span class="badge text-bg-light">{{ $log->status }}</span>
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-arrow-repeat"></i>Belum ada aktivitas sinkronisasi.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Status aplikasi</h2>
                <div class="d-grid gap-2 small">
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Koneksi</span><span class="badge text-bg-success"><span data-connection-label>Online</span></span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Mode tampilan</span><span class="fw-semibold">{{ request()->cookie('pwa_mode') ? 'Standalone' : 'Browser' }}</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Service worker</span><span class="fw-semibold" id="sw-status">Memeriksa…</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted-2">Materi offline</span><span class="fw-semibold">{{ $downloads->count() }}</span></div>
                </div>
            </div>
        </div>
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2"><i class="bi bi-shield-lock me-2 text-purple"></i>Keamanan offline</h2>
                <ul class="small text-muted-2 ps-3 mb-0 d-grid gap-2">
                    <li>Cache privat tidak dibagikan antar akun.</li>
                    <li>Draft lokal tidak dianggap terkirim sebelum server memvalidasi.</li>
                    <li>Konflik tidak menimpa tulisan tanpa persetujuan.</li>
                    <li>Anda dapat menghapus materi offline kapan saja.</li>
                    <li>Logout membersihkan draft lokal sensitif.</li>
                </ul>
            </div>
        </div>
        <div class="audio-tile">
            <small class="text-uppercase fw-bold" style="letter-spacing:.08em;">Tips</small>
            <h2 class="h5 fw-bold mt-1">Uji mode offline.</h2>
            <p class="small mb-3" style="color:#ddd6fe;">Setelah memasang aplikasi, matikan koneksi dan buka kembali halaman yang pernah dibuka. Draft akan tersimpan lokal dan tersedia saat Anda kembali online.</p>
            <a href="{{ route('pwa.guide') }}" class="btn btn-sm btn-light rounded-pill fw-bold">Buka panduan</a>
        </div>
    </div>
</div>
@endsection
