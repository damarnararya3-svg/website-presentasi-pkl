@props(['variant' => 'neutral'])

@php
    $variants = [
        'neutral' => 'badge-neutral',
        'accent' => 'badge-accent',
        'success' => 'badge-success',
        'warning' => 'badge-warning',
        'info' => 'badge-info',
        'outline' => 'badge-outline',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . ($variants[$variant] ?? $variants['neutral'])]) }}>{{ $slot }}</span>
