@props(['user' => null, 'size' => null, 'initials' => null])
@php
    $avatarUser = $user ?? auth()->user();
    $avatarInitials = $initials ?: strtoupper(mb_substr($avatarUser?->name ?? '?', 0, 2));
    $avatarStyle = $size
        ? 'width: '.$size.'px; height: '.$size.'px; font-size: '.max(11, (int) round($size * 0.32)).'px;'
        : null;
@endphp
@if($avatarUser?->avatar_path)
    <img
        src="{{ route('profile.avatar', ['user' => $avatarUser, 'v' => $avatarUser->updated_at?->timestamp]) }}"
        alt="Foto profil {{ $avatarUser->name }}"
        class="avatar avatar-photo"
        @if($avatarStyle) style="{{ $avatarStyle }}" @endif
        loading="lazy"
    >
@else
    <span class="avatar" @if($avatarStyle) style="{{ $avatarStyle }}" @endif aria-hidden="true">{{ $avatarInitials }}</span>
@endif
