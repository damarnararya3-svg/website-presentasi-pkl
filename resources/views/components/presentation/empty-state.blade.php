@props([
    'title' => 'Belum ada data',
    'icon' => 'file-text',
    'level' => 3,
])

@php
    $headingLevel = max(2, min(6, (int) $level));
    $headingTag = 'h' . $headingLevel;
@endphp

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <span class="empty-state__icon" aria-hidden="true">
        <x-presentation.icon :name="$icon" :size="32" />
    </span>

    <{{ $headingTag }} class="text-h4">{{ $title }}</{{ $headingTag }}>

    @if ($slot->isNotEmpty())
        <p class="max-w-[48ch] text-body-sm text-muted-strong">{{ $slot }}</p>
    @endif
</div>
