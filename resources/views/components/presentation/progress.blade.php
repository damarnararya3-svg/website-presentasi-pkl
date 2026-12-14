@props([
    'value' => 0,
    'max' => 12,
    'label' => 'Progres presentasi',
])

@php
    $maxValue = max(1, (int) $max);
    $current = max(0, min($maxValue, (int) $value));
    $percentage = ($current / $maxValue) * 100;
@endphp

<div {{ $attributes->merge(['class' => 'progress']) }}>
    <div class="progress__meta">
        <span>{{ $label }}</span>
        <span>{{ $current }} / {{ $maxValue }}</span>
    </div>

    <div
        class="progress__track"
        role="progressbar"
        aria-label="{{ $label }}"
        aria-valuemin="0"
        aria-valuemax="{{ $maxValue }}"
        aria-valuenow="{{ $current }}"
    >
        <div class="progress__bar" style="width: {{ $percentage }}%"></div>
    </div>
</div>
