<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#6d28d9">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>@yield('title', 'Masuk') · dlhypnowrite</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="auth-page">
        <section class="auth-art">
            <a class="brand" href="{{ route('home') }}" style="color:#fff;">
                <span class="brand-mark" style="background:rgba(255,255,255,.14); box-shadow:none;">d<span>w</span></span>
                <span class="brand-name text-white">dlhypnowrite<small style="color:#c4b5fd;">Dr Mimin Sahmini</small></span>
            </a>
            <div>
                <div class="eyebrow mb-3" style="background:rgba(255,255,255,.12); color:#ede9fe; border-color:rgba(255,255,255,.2);">
                    <i class="bi bi-stars"></i> Satu ruang untuk belajar dan berkarya
                </div>
                <h1>Fokus. Tulis.<br>Teliti. <span style="color:#f4d77a;">Berkarya.</span></h1>
                <p class="mt-3">Pelajari materi, latih konsentrasi, kembangkan tulisan, dan bangun penelitian dalam satu ekosistem digital yang dapat dipasang di perangkat Anda.</p>
            </div>
            <div class="quote">“Menulis bukan menunggu inspirasi, tetapi menyiapkan ruang agar ide berani datang.”<br><span class="fw-semibold mt-2 d-inline-block" style="color:#f4d77a;">— Dr Mimin Sahmini</span></div>
        </section>
        <section class="auth-panel">
            <div class="auth-box">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-muted-2 small mb-4">
                    <i class="bi bi-arrow-left"></i> Kembali ke halaman utama
                </a>
                @yield('content')
            </div>
        </section>
    </main>
</body>
</html>
