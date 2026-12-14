@props([
    'label' => 'Belum tersedia',
    'asset' => null,
    'dimensions' => null,
    'ratio' => null,
])

<div
    {{ $attributes->merge(['class' => 'asset-placeholder']) }}
    @if ($ratio) style="aspect-ratio: {{ $ratio }};" @endif
    role="img"
    aria-label="{{ $label }}{{ $asset ? ' — ' . $asset : '' }}{{ $dimensions ? ' — ' . $dimensions : '' }}"
>
    <x-presentation.icon name="image" :size="24" class="asset-placeholder__icon" />

    <span class="asset-placeholder__label">{{ $label }}</span>

    @if ($asset || $dimensions)
        <span class="asset-placeholder__meta">
            {{ $asset }}@if ($asset && $dimensions) · @endif{{ $dimensions }}
        </span>
    @endif
</div>
