@props([
    'user' => null,
    'name' => null,
    'image' => null,
    'size' => 'md', // sm, md, lg, xl, xxl
    'status' => null, // online, offline, busy, away
    'bordered' => false,
    'class' => ''
])

@php
    $sizeClasses = [
        'sm' => 'avatar-sm',
        'md' => 'avatar-md',
        'lg' => 'avatar-lg',
        'xl' => 'avatar-xl',
        'xxl' => 'avatar-xxl',
    ];
    
    $sizeClass = $sizeClasses[$size] ?? 'avatar-md';
    $statusClass = $status ? "avatar-{$status}" : '';
    $borderClass = $bordered ? 'avatar-bordered' : '';
    
    $displayName = $user ? $user->name : $name;
    $displayImage = $user ? ($user->avatar ?? null) : $image;
    $initials = $displayName ? strtoupper(substr($displayName, 0, 2)) : '?';
@endphp

<div class="avatar {{ $sizeClass }} {{ $statusClass }} {{ $borderClass }} {{ $class }}">
    @if($displayImage)
        <img src="{{ asset('storage/' . $displayImage) }}" alt="{{ $displayName }}">
    @else
        <div class="avatar-fallback">
            {{ $initials }}
        </div>
    @endif
</div>