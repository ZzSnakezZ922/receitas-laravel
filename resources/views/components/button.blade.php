@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'default',
    'icon' => null,
    'href' => null,
    'class' => ''
])

@php
    $variantClasses = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'success' => 'btn-success',
        'danger' => 'btn-danger',
        'warning' => 'btn-warning',
        'info' => 'btn-info',
        'light' => 'btn-light',
        'dark' => 'btn-dark',
        'outline-primary' => 'btn-outline-primary',
        'outline-secondary' => 'btn-outline-secondary',
        'outline-danger' => 'btn-outline-danger',
    ];
    
    $sizeClasses = [
        'sm' => 'btn-sm',
        'default' => '',
        'lg' => 'btn-lg',
    ];
    
    $classList = "btn {$variantClasses[$variant]} {$sizeClasses[$size]} {$class}";
    $iconHtml = $icon ? "<i class='bi bi-{$icon}'></i> " : '';
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $classList }}" {{ $attributes->except(['href']) }}>
        {!! $iconHtml !!}{{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $classList }}" {{ $attributes }}>
        {!! $iconHtml !!}{{ $slot }}
    </button>
@endif