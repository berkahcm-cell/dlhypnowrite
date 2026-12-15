@php
    $registration = $registration ?? null;
    $activeCount = $event->active_registrations_count ?? $event->activeRegistrationCount();
@endphp
<div class="card card-clean card-lift h-100 overflow-hidden">
    @if($event->posterUrl())
        <img src="{{ $event->posterUrl() }}" class="event-poster" alt="Poster {{ $event->title }}" loading="lazy">
    @else
        <div class="event-cover">
            <i class="bi bi-{{ $event->type === 'workshop' ? 'tools' : 'mic' }}"></i>
            <span>{{ $event->typeLabel() }}</span>
        </div>
    @endif
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge badge-soft">{{ $event->typeLabel() }}</span>
            <span class="badge badge-gold">{{ $event->modeLabel() }}</span>
            @if($registration?->isActive())
                <span class="badge text-bg-success">Terdaftar</span>
            @endif
            @if($event->status !== 'published')
                <span class="badge text-bg-{{ $event->statusBadge() }}">{{ $event->statusLabel() }}</span>
            @endif
        </div>
        <h3 class="h5 fw-bold">{{ $event->title }}</h3>
        <div class="small text-muted-2 mb-2"><i class="bi bi-calendar-event me-1 text-purple"></i>{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</div>
        @if($event->speaker)
            <div class="small text-muted-2 mb-3"><i class="bi bi-person-badge me-1 text-purple"></i>{{ $event->speaker }}</div>
        @endif
        <div class="mt-auto pt-3 d-flex justify-content-between align-items-center gap-2">
            <span class="badge text-bg-light">{{ $event->capacity ? $activeCount.'/'.$event->capacity.' peserta' : 'Kuota terbuka' }}</span>
            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-soft btn-sm">Detail <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>
