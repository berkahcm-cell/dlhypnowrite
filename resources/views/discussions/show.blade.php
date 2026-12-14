@extends('layouts.app')

@section('title', $topic->title)
@section('page-heading', $topic->title)
@section('section', 'Diskusi · '.$topic->classRoom->course->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('courses.show', $topic->classRoom->course) }}">{{ $topic->classRoom->course->name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">Diskusi</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    @if($topic->is_pinned)<span class="badge badge-gold"><i class="bi bi-pin-angle me-1"></i>Disematkan</span>@endif
                    @if($topic->is_locked)<span class="badge text-bg-secondary"><i class="bi bi-lock me-1"></i>Terkunci</span>@endif
                    <span class="badge badge-soft">{{ $topic->classRoom->name }}</span>
                </div>
                <h1 class="h3 fw-bold mb-3">{{ $topic->title }}</h1>
                <div class="prose">{!! nl2br(e($topic->body)) !!}</div>
                <div class="d-flex align-items-center gap-2 mt-4 pt-3 border-top">
                    <x-user-avatar :user="$topic->author" />
                    <div class="small"><div class="fw-semibold">{{ $topic->author->name }}</div><div class="text-muted-2">{{ $topic->created_at->translatedFormat('d F Y, H:i') }}</div></div>
                </div>
            </div>
        </div>

        <h2 class="h6 fw-bold mb-3">{{ $topic->posts->count() }} balasan</h2>
        @foreach($topic->posts as $post)
            <div class="card card-clean mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex align-items-start gap-2">
                        <x-user-avatar :user="$post->author" />
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><span class="fw-semibold small">{{ $post->author->name }}</span> <span class="text-muted-2" style="font-size:.7rem;">{{ $post->created_at->diffForHumans() }}</span></div>
                                @if($post->author_id ?? false) @endif
                            </div>
                            <div class="small mt-2">{!! nl2br(e($post->body)) !!}</div>
                            <div class="d-flex align-items-center gap-2 mt-3">
                                <form method="POST" action="{{ route('discussions.like', $post) }}">@csrf<button class="btn btn-sm btn-light rounded-pill"><i class="bi bi-heart{{ $post->likes->where('user_id', auth()->id())->count() ? '-fill text-danger' : '' }} me-1"></i>{{ $post->likes->count() }}</button></form>
                                <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="collapse" data-bs-target="#reply-{{ $post->id }}"><i class="bi bi-reply me-1"></i>Balas</button>
                            </div>
                            <div class="collapse mt-2" id="reply-{{ $post->id }}">
                                <form method="POST" action="{{ route('discussions.reply', $topic) }}">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $post->id }}">
                                    <div class="input-group"><input name="body" class="form-control form-control-sm" placeholder="Tulis balasan…" required><button class="btn btn-brand btn-sm">Kirim</button></div>
                                </form>
                            </div>
                            @foreach($post->replies as $reply)
                                <div class="mt-3 ps-3 border-start">
                                    <div class="d-flex align-items-start gap-2">
                                        <x-user-avatar :user="$reply->author" :size="28" />
                                        <div><div class="small"><span class="fw-semibold">{{ $reply->author->name }}</span> <span class="text-muted-2" style="font-size:.7rem;">{{ $reply->created_at->diffForHumans() }}</span></div><div class="small text-muted-2 mt-1">{!! nl2br(e($reply->body)) !!}</div></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if(!$topic->is_locked || auth()->user()->isLecturer())
            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2">Tulis balasan</h2>
                    <form method="POST" action="{{ route('discussions.reply', $topic) }}">
                        @csrf
                        <textarea name="body" class="form-control" rows="4" placeholder="Sampaikan gagasan, pertanyaan, atau apresiasi…" required></textarea>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-muted-2" style="font-size:.72rem;"><i class="bi bi-info-circle me-1"></i>Jaga etika diskusi dan hormati karya orang lain.</span>
                            <button class="btn btn-brand btn-sm">Kirim balasan <i class="bi bi-send ms-1"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
    <div class="col-lg-4">
        <div class="card card-clean mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Konteks diskusi</h2>
                <div class="small d-grid gap-2">
                    <div><i class="bi bi-journal-bookmark me-2 text-purple"></i>{{ $topic->classRoom->course->name }}</div>
                    <div><i class="bi bi-easel me-2 text-purple"></i>{{ $topic->classRoom->name }}</div>
                    <div><i class="bi bi-person-badge me-2 text-purple"></i>{{ $topic->classRoom->lecturer->name }}</div>
                    <div><i class="bi bi-chat-dots me-2 text-purple"></i>{{ $topic->posts->count() }} balasan</div>
                </div>
            </div>
        </div>
        <div class="card card-clean">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2">Etika berdiskusi</h2>
                <ul class="small text-muted-2 ps-3 mb-0 d-grid gap-2">
                    <li>Kritik gagasan, bukan pribadi.</li>
                    <li>Sertakan alasan dan bukti bila mengklaim.</li>
                    <li>Hormati hak cipta dan sumber.</li>
                    <li>Jaga data pribadi tetap privat.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
