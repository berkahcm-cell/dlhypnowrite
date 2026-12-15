@extends('layouts.app')

@section('title', 'Preferensi Notifikasi')
@section('page-heading', 'Preferensi notifikasi')
@section('section', 'Notifikasi')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('notifications.index') }}">Notifikasi</a></li>
        <li class="breadcrumb-item active" aria-current="page">Preferensi</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-xl-7">
        <form method="POST" action="{{ route('notifications.preferences.update') }}">
            @csrf @method('PUT')
            <div class="card card-clean mb-4">
                <div class="card-body p-4">
                    <div class="section-kicker mb-1">Kategori notifikasi</div>
                    <h1 class="h4 fw-bold mb-1">Pilih kabar yang ingin Anda terima.</h1>
                    <p class="text-muted-2 small mb-4">Notifikasi dalam aplikasi dan email mengikuti pilihan kategori di bawah ini.</p>

                    <div class="d-grid gap-2">
                        @foreach($categories as $key => $label)
                            <label class="d-flex align-items-center justify-content-between gap-3 border rounded-3 p-3" style="cursor:pointer; background:#fcfbff;">
                                <span>
                                    <span class="fw-semibold small d-block">{{ $label }}</span>
                                    <span class="text-muted-2" style="font-size:.72rem;">
                                        @switch($key)
                                            @case('materials') Materi baru yang diterbitkan di kelas Anda. @break
                                            @case('assignments') Tugas menulis baru beserta tenggatnya. @break
                                            @case('deadlines') Pengingat ketika tenggat tugas sudah dekat. @break
                                            @case('feedback') Nilai, umpan balik, dan permintaan revisi. @break
                                            @case('quiz') Quiz, pre-test, dan post-test baru. @break
                                            @case('discussions') Balasan pada topik diskusi yang Anda ikuti. @break
                                            @case('research') Review ide penelitian dan proposal. @break
                                            @case('events') Pendaftaran dan informasi workshop atau seminar. @break
                                        @endswitch
                                    </span>
                                </span>
                                <span class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="categories[]" value="{{ $key }}" @checked($user->wantsNotification($key)) aria-label="{{ $label }}">
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card card-clean">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="fw-bold">Kirim juga melalui email</div>
                            <div class="text-muted-2 small">Notifikasi dikirim ke {{ $user->email }}. Dalam aplikasi tetap muncul untuk kategori yang dipilih.</div>
                        </div>
                        <span class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="email" value="1" @checked($user->wantsEmailNotifications()) aria-label="Kirim notifikasi email">
                        </span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('notifications.index') }}" class="btn btn-light btn-sm">Kembali</a>
                        <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Simpan preferensi</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="col-xl-5">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2"><i class="bi bi-shield-check me-2 text-purple"></i>Kendali Anda</h2>
                <ul class="small text-muted-2 ps-3 mb-0 d-grid gap-2">
                    <li>Anda dapat mematikan kategori tertentu tanpa kehilangan akses ke fitur.</li>
                    <li>Notifikasi email hanya dikirim bila sakelar email aktif.</li>
                    <li>Notifikasi dalam aplikasi dapat ditandai dibaca satu per satu atau sekaligus.</li>
                    <li>Push notification perangkat mengikuti izin browser dan dapat dicabut dari halaman PWA.</li>
                </ul>
            </div>
        </div>
        <div class="audio-tile">
            <small class="text-uppercase fw-bold" style="letter-spacing:.08em;">Tips</small>
            <h2 class="h5 fw-bold mt-1">Fokus tanpa kebisingan.</h2>
            <p class="small mb-3" style="color:#ddd6fe;">Matikan kategori yang tidak Anda butuhkan agar notifikasi tetap relevan dengan ritme belajar Anda.</p>
            <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-light rounded-pill fw-bold">Lihat notifikasi</a>
        </div>
    </div>
</div>
@endsection
