@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-heading', 'Notifikasi')
@section('section', 'Aktivitas & pengingat')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="section-kicker mb-1">Notification center</div>
        <h1 class="page-title">Notifikasi</h1>
        <p class="text-muted-2 mb-0 small">{{ $unreadCount }} notifikasi belum dibaca dari {{ $notifications->total() }} total notifikasi.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('notifications.preferences') }}" class="btn btn-soft btn-sm"><i class="bi bi-sliders me-1"></i>Preferensi</a>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button class="btn btn-outline-brand btn-sm"><i class="bi bi-check2-all me-1"></i>Tandai semua dibaca</button>
            </form>
        @endif
    </div>
</div>

<div class="card card-clean">
    <div class="card-body p-2 p-lg-3">
        @forelse($notifications as $notification)
            @php($data = $notification->data)
            <div class="d-flex flex-wrap align-items-start gap-3 p-3 rounded-3 mb-2 {{ $notification->read_at ? '' : 'notification-unread' }}">
                <span class="stat-icon tone-{{ $notification->read_at ? 'violet' : 'purple' }} flex-shrink-0"><i class="bi bi-{{ $data['icon'] ?? 'bell' }}"></i></span>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="fw-semibold">{{ $data['title'] ?? 'Notifikasi' }}</span>
                        @if(! $notification->read_at)<span class="badge text-bg-danger" style="font-size:.6rem;">Baru</span>@endif
                    </div>
                    <div class="text-muted-2 small mt-1">{{ $data['message'] ?? '' }}</div>
                    <div class="text-muted-2 mt-2" style="font-size:.72rem;"><i class="bi bi-clock me-1"></i>{{ $notification->created_at->translatedFormat('d F Y, H:i') }} · {{ $notification->created_at->diffForHumans() }}</div>
                </div>
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="align-self-center">
                    @csrf
                    <button class="btn btn-sm {{ $notification->read_at ? 'btn-light' : 'btn-brand' }}">{{ $notification->read_at ? 'Buka' : 'Tandai & buka' }} <i class="bi bi-arrow-right ms-1"></i></button>
                </form>
            </div>
        @empty
            <div class="empty-state py-5"><i class="bi bi-bell-slash"></i><div class="fw-bold text-dark">Belum ada notifikasi</div><div class="small mt-1">Notifikasi materi, tugas, nilai, diskusi, quiz, dan riset akan muncul di sini.</div></div>
        @endforelse
    </div>
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
