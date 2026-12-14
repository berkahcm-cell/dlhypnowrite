<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#6d28d9">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>@yield('title', 'Dashboard') · dlhypnowrite</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body">
    @php
        $unreadNotifications = auth()->user()->unreadNotifications()->latest()->take(5)->get();
        $unreadNotificationCount = auth()->user()->unreadNotifications()->count();
    @endphp
    <aside class="sidebar-desktop">
        <a class="brand px-2 mb-3" href="{{ route('dashboard') }}">
            <span class="brand-mark">d<span>w</span></span>
            <span class="brand-name">dlhypnowrite<small>Dr Mimin Sahmini</small></span>
        </a>
        <div class="sidebar-scroll">
            @include('partials.sidebar')
        </div>
        <div class="side-foot">
            <div class="side-user">
                <x-user-avatar :user="auth()->user()" />
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-bold small text-truncate">{{ auth()->user()->name }}</div>
                    <div class="text-muted-2" style="font-size:.7rem;">{{ auth()->user()->role->label() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-link text-muted-2 p-1" title="Keluar" aria-label="Keluar"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar d-flex align-items-center px-3 px-lg-4">
            <button class="btn btn-soft btn-sm d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <div class="flex-grow-1 min-w-0">
                <div class="text-muted-2 d-none d-md-block" style="font-size:.72rem; font-weight:700; letter-spacing:.07em; text-transform:uppercase;">@yield('section', 'Ruang belajar')</div>
                <div class="fw-bold text-truncate">@yield('page-heading', View::getSection('title', 'Dashboard'))</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill {{ request()->cookie('offline') ? 'text-bg-secondary' : 'text-bg-success' }} d-none d-sm-inline"><i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i><span data-connection-label>Online</span></span>
                <button type="button" class="btn btn-sm btn-outline-brand js-install-pwa d-none"><i class="bi bi-download me-1"></i><span class="d-none d-md-inline">Instal</span></button>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light rounded-circle p-0 position-relative" style="width:38px;height:38px;" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
                        <i class="bi bi-bell"></i>
                        @if($unreadNotificationCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger" style="font-size:.55rem;">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2 notif-menu">
                        <li class="d-flex justify-content-between align-items-center px-2 py-1">
                            <span class="fw-bold small">Notifikasi</span>
                            @if($unreadNotificationCount > 0)
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button class="btn btn-link btn-sm p-0 small text-decoration-none">Tandai semua</button>
                                </form>
                            @endif
                        </li>
                        @forelse($unreadNotifications as $notification)
                            @php($data = $notification->data)
                            <li>
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 text-wrap small py-2">
                                        <span class="d-flex gap-2">
                                            <span class="mini-icon flex-shrink-0" style="width:30px;height:30px;font-size:.85rem;"><i class="bi bi-{{ $data['icon'] ?? 'bell' }}"></i></span>
                                            <span class="min-w-0">
                                                <span class="fw-semibold d-block">{{ $data['title'] ?? 'Notifikasi' }}</span>
                                                <span class="text-muted-2 d-block" style="font-size:.7rem;">{{ Str::limit($data['message'] ?? '', 90) }}</span>
                                                <span class="text-muted-2 d-block" style="font-size:.66rem;">{{ $notification->created_at->diffForHumans() }}</span>
                                            </span>
                                        </span>
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li><div class="px-3 py-4 text-center text-muted-2 small"><i class="bi bi-bell-slash d-block fs-4 mb-1"></i>Tidak ada notifikasi belum dibaca.</div></li>
                        @endforelse
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item rounded-2 text-center small fw-bold" href="{{ route('notifications.index') }}">Lihat semua notifikasi</a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light rounded-circle p-0" style="width:38px;height:38px;" data-bs-toggle="dropdown" aria-expanded="false">
                        <x-user-avatar :user="auth()->user()" :size="38" />
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2">
                        <li class="px-2 py-1"><div class="fw-bold small">{{ auth()->user()->name }}</div><div class="text-muted-2" style="font-size:.72rem;">{{ auth()->user()->email }}</div></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item rounded-2 small" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil saya</a></li>
                        <li><a class="dropdown-item rounded-2 small" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifikasi</a></li>
                        <li><a class="dropdown-item rounded-2 small" href="{{ route('notifications.preferences') }}"><i class="bi bi-sliders me-2"></i>Preferensi notifikasi</a></li>
                        <li><a class="dropdown-item rounded-2 small" href="{{ route('pwa.index') }}"><i class="bi bi-phone me-2"></i>Perangkat & PWA</a></li>
                        @if(auth()->user()->isLecturer() || auth()->user()->isAdmin())
                            <li><a class="dropdown-item rounded-2 small" href="/admin"><i class="bi bi-speedometer2 me-2"></i>Panel admin</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item rounded-2 small text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="app-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav" style="width:280px;">
        <div class="offcanvas-header pb-2">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">d<span>w</span></span>
                <span class="brand-name">dlhypnowrite<small>Dr Mimin Sahmini</small></span>
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body pt-1">@include('partials.sidebar')</div>
    </div>

    <div class="offline-bar" role="status"><i class="bi bi-wifi-off me-2"></i>Offline — draft Anda tersimpan di perangkat.</div>

    <div class="pwa-install card border-0 shadow-lg">
        <div class="card-body p-3">
            <div class="d-flex align-items-start gap-2">
                <span class="brand-mark" style="width:38px;height:38px;border-radius:11px;font-size:1rem;">d<span>w</span></span>
                <div class="flex-grow-1">
                    <div class="fw-bold small">Pasang aplikasi</div>
                    <div class="text-muted-2" style="font-size:.76rem;">Gunakan menu browser <strong>Instal aplikasi</strong> atau <strong>Add to Home Screen</strong> untuk pengalaman layar penuh.</div>
                </div>
                <button type="button" class="btn-close ms-1" data-dismiss-pwa aria-label="Tutup"></button>
            </div>
        </div>
    </div>
</body>
</html>
