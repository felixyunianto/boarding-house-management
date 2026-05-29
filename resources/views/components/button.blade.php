@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'fullWidth' => false
])

@php

    $variants = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'danger' => 'btn-danger',
        'success' => 'btn-success',
        'outline-primary' => 'btn-outline-primary',
        'outline-danger' => 'btn-outline-danger',
        'outline' => 'btn-outline',
    ];

    $sizes = [
        'sm' => 'btn-sm',
        'md' => 'btn-md',
        'lg' => 'btn-lg',
    ];

@endphp

<button
    type="{{ $type }}"

    {{ $attributes->class([
        'btn',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        'full-width' => $fullWidth,
    ]) }}>

    @if ($icon)
        <i class="mdi {{ $icon }}"></i>
    @endif

    {{ $slot }}

</button>