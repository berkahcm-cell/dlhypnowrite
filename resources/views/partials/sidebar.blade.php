@php($user = auth()->user())
<div class="side-label">Ruang belajar</div>
<a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
<a class="side-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}"><i class="bi bi-journal-bookmark"></i> Mata kuliah</a>
<a class="side-link {{ request()->routeIs('events.index') || request()->routeIs('events.show') || request()->routeIs('events.mine') ? 'active' : '' }}" href="{{ route('events.index') }}"><i class="bi bi-calendar-event"></i> Agenda & seminar</a>
<a class="side-link {{ request()->routeIs('hypno.*') ? 'active' : '' }}" href="{{ route('hypno.index') }}"><i class="bi bi-soundwave"></i> Hypno-Literacy</a>
<a class="side-link {{ request()->routeIs('quizzes.*') ? 'active' : '' }}" href="{{ route('quizzes.index') }}"><i class="bi bi-patch-question"></i> Quiz & evaluasi</a>
<a class="side-link {{ request()->routeIs('reflections.*') ? 'active' : '' }}" href="{{ route('reflections.index') }}"><i class="bi bi-journal-text"></i> Refleksi</a>
<a class="side-link {{ request()->routeIs('portfolio.*') ? 'active' : '' }}" href="{{ route('portfolio.index') }}"><i class="bi bi-collection"></i> Portofolio</a>

<div class="side-label">Riset & inovasi</div>
<a class="side-link {{ request()->routeIs('research.ideas.*') ? 'active' : '' }}" href="{{ route('research.ideas.index') }}"><i class="bi bi-lightbulb"></i> Ide penelitian</a>
<a class="side-link {{ request()->routeIs('research.proposals.*') ? 'active' : '' }}" href="{{ route('research.proposals.index') }}"><i class="bi bi-file-earmark-richtext"></i> Proposal penelitian</a>
<a class="side-link {{ request()->routeIs('research.projects.*') ? 'active' : '' }}" href="{{ route('research.projects.index') }}"><i class="bi bi-diagram-3"></i> Proyek penelitian</a>
<a class="side-link {{ request()->routeIs('research.datasets.*') ? 'active' : '' }}" href="{{ route('research.datasets.index') }}"><i class="bi bi-database"></i> Repositori data</a>
<a class="side-link {{ request()->routeIs('research.innovations.*') ? 'active' : '' }}" href="{{ route('research.innovations.index') }}"><i class="bi bi-lightbulb"></i> Innovation Center</a>
<a class="side-link {{ request()->routeIs('research.opportunities.*') ? 'active' : '' }}" href="{{ route('research.opportunities.index') }}"><i class="bi bi-trophy"></i> Peluang riset</a>
<a class="side-link {{ request()->routeIs('research.references.*') ? 'active' : '' }}" href="{{ route('research.references.index') }}"><i class="bi bi-bookmarks"></i> Referensi ilmiah</a>
<a class="side-link {{ request()->routeIs('research.publications.*') ? 'active' : '' }}" href="{{ route('research.publications.index') }}"><i class="bi bi-file-earmark-text"></i> Publikasi</a>

<div class="side-label">Aplikasi</div>
<a class="side-link {{ request()->routeIs('pwa.*') ? 'active' : '' }}" href="{{ route('pwa.index') }}"><i class="bi bi-phone"></i> PWA & perangkat</a>
<a class="side-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profil saya</a>
@if($user->isLecturer() || $user->isAdmin())
    <a class="side-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="bi bi-bar-chart-line"></i> Laporan & analitik</a>
    <a class="side-link" href="/admin"><i class="bi bi-speedometer2"></i> Panel admin</a>
@endif
