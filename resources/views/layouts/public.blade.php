<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#6d28d9">
    <meta name="description" content="dlhypnowrite Dr Mimin Sahmini — platform pembelajaran digital, hypno-literacy, menulis kreatif, penelitian, dan inovasi.">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'dlhypnowrite') · Dr Mimin Sahmini</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg public-nav sticky-top py-2">
        <div class="container">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">d<span>w</span></span>
                <span class="brand-name">dlhypnowrite<small>Dr Mimin Sahmini</small></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav mx-auto mt-3 mt-lg-0 gap-lg-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('program') ? 'active' : '' }}" href="{{ route('program') }}">Program</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}">Agenda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery*') ? 'active' : '' }}" href="{{ route('gallery') }}">Galeri Karya</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pwa.guide') ? 'active' : '' }}" href="{{ route('pwa.guide') }}">Panduan PWA</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <button type="button" class="btn btn-sm btn-soft js-install-pwa d-none"><i class="bi bi-download me-1"></i> Instal Aplikasi</button>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-brand"><i class="bi bi-grid me-1"></i> Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-brand">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if (session('status'))
        <div class="container mt-3">
            <div class="alert alert-success border-0 rounded-4 d-flex align-items-center gap-2 mb-0">
                <i class="bi bi-check-circle-fill"></i><span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    @yield('content')

    <footer class="footer pt-5 pb-4 mt-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <a class="brand mb-3" href="{{ route('home') }}">
                        <span class="brand-mark">d<span>w</span></span>
                        <span class="brand-name text-white">dlhypnowrite<small>Dr Mimin Sahmini</small></span>
                    </a>
                    <p class="small mt-3 mb-3" style="max-width: 430px; color:#c4b5fd;">Platform pembelajaran digital yang memadukan literasi, kreativitas, penelitian, inovasi, dan teknologi dalam satu ekosistem.</p>
                    <div class="small fw-semibold" style="color:#f4d77a;">Learn • Focus • Create • Research • Innovate</div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="text-white fw-bold small text-uppercase mb-3" style="letter-spacing:.08em;">Jelajahi</div>
                    <div class="d-grid gap-2 small">
                        <a href="{{ route('program') }}">Program</a>
                        <a href="{{ route('events.index') }}">Agenda</a>
                        <a href="{{ route('gallery') }}">Galeri karya</a>
                        <a href="{{ route('pwa.guide') }}">Panduan PWA</a>
                        <a href="{{ route('login') }}">Masuk ke platform</a>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="text-white fw-bold small text-uppercase mb-3" style="letter-spacing:.08em;">Kontak</div>
                    <div class="d-grid gap-2 small">
                        <span><i class="bi bi-envelope me-2"></i>mimin@dlhypnowrite.test</span>
                        <span><i class="bi bi-geo-alt me-2"></i>Program Studi Pendidikan Bahasa Indonesia</span>
                        <span><i class="bi bi-shield-check me-2"></i>Konten edukatif, bukan layanan terapi.</span>
                    </div>
                </div>
            </div>
            <hr class="border-secondary opacity-25 my-4">
            <div class="d-flex flex-wrap justify-content-between gap-2 small" style="color:#a78bfa;">
                <span>&copy; {{ date('Y') }} dlhypnowrite — Dr Mimin Sahmini. Seluruh hak cipta karya tetap pada pemiliknya.</span>
                <span>Versi 2.1 · <span data-connection-label>{{ request()->cookie('offline') ? 'Offline' : 'Online' }}</span></span>
            </div>
        </div>
    </footer>

    <div class="offline-bar" role="status"><i class="bi bi-wifi-off me-2"></i>Anda sedang offline. Materi yang tersimpan tetap dapat dibuka.</div>

    <div class="pwa-install card border-0 shadow-lg">
        <div class="card-body p-3">
            <div class="d-flex align-items-start gap-2">
                <span class="brand-mark" style="width:38px;height:38px;border-radius:11px;font-size:1rem;">d<span>w</span></span>
                <div class="flex-grow-1">
                    <div class="fw-bold small">Pasang dlhypnowrite</div>
                    <div class="text-muted-2" style="font-size:.76rem;">Akses lebih cepat dan pengalaman layar penuh. Gunakan menu browser <strong>Instal aplikasi</strong> atau <strong>Add to Home Screen</strong>.</div>
                </div>
                <button type="button" class="btn-close ms-1" data-dismiss-pwa aria-label="Tutup"></button>
            </div>
        </div>
    </div>
</body>
</html>
