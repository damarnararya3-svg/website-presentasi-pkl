@props([
    'asset' => null,
    'index' => null,
    'month' => null,
    'label' => null,
    'dimensions' => null,
    'ratio' => null,
    'fit' => null,
    'alt' => null,
    'caption' => null,
    'group' => null,
    'lightbox' => true,
    'priority' => false,
])

@php
    $media = $asset
        ? app(\App\Support\PresentationAssets::class)->resolve($asset, $index, $month)
        : null;

    $placeholderLabel = $label ?? $media['label'] ?? 'Belum tersedia';
    $placeholderDimensions = $dimensions ?? $media['dimensions'] ?? null;
    $altText = $alt ?? $media['alt'] ?? $placeholderLabel;
    $captionText = $caption ?? $media['caption'] ?? $altText;
    $ratioValue = $ratio ?? $media['ratio'] ?? null;
    $fitValue = $fit ?? $media['fit'] ?? 'cover';
    $groupValue = $group ?? 'asset-' . ($asset ?? 'lainnya') . ($index !== null ? '-' . $index : '');
@endphp

@if ($media)
    <span
        {{ $attributes->class(['asset-media', 'asset-media--' . $fitValue]) }}
        @if ($ratioValue) style="aspect-ratio: {{ $ratioValue }};" @endif
    >
        @if ($lightbox)
            <button
                type="button"
                class="asset-media__trigger"
                data-lightbox-trigger
                data-lightbox-group="{{ $groupValue }}"
                data-lightbox-src="{{ $media['url'] }}"
                data-lightbox-alt="{{ $altText }}"
                data-lightbox-caption="{{ $captionText }}"
                aria-label="Perbesar gambar: {{ $altText }}"
            >
                <picture class="asset-media__picture">
                    @if (! empty($media['webp']))
                        <source srcset="{{ $media['webp'] }}" type="image/webp">
                    @endif
                    <img
                        class="asset-media__image"
                        src="{{ $media['url'] }}"
                        alt="{{ $altText }}"
                        @if ($media['width']) width="{{ $media['width'] }}" @endif
                        @if ($media['height']) height="{{ $media['height'] }}" @endif
                        loading="{{ $priority ? 'eager' : 'lazy' }}"
                        decoding="async"
                        @if ($priority) fetchpriority="high" @endif
                    >
                </picture>
            </button>
        @else
            <picture class="asset-media__picture">
                @if (! empty($media['webp']))
                    <source srcset="{{ $media['webp'] }}" type="image/webp">
                @endif
                <img
                    class="asset-media__image"
                    src="{{ $media['url'] }}"
                    alt="{{ $altText }}"
                    @if ($media['width']) width="{{ $media['width'] }}" @endif
                    @if ($media['height']) height="{{ $media['height'] }}" @endif
                    loading="{{ $priority ? 'eager' : 'lazy' }}"
                    decoding="async"
                    @if ($priority) fetchpriority="high" @endif
                >
            </picture>
        @endif
    </span>
@else
    <x-presentation.asset-placeholder
        {{ $attributes }}
        :label="$placeholderLabel"
        :asset="$asset"
        :dimensions="$placeholderDimensions"
        :ratio="$ratioValue"
    />
@endif
