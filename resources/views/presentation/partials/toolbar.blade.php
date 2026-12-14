@php
    $totalSlides = count($slides);
    $previous = max(1, $activeSlide - 1);
    $next = min($totalSlides, $activeSlide + 1);
    $hasPrevious = $activeSlide > 1;
    $hasNext = $activeSlide < $totalSlides;
@endphp

<div class="presentation-toolbar" role="toolbar" aria-label="Navigasi dan tampilan presentasi">
    <a
        href="{{ route('presentation.show', ['slide' => $previous]) }}"
        class="toolbar-button"
        data-slide-prev
        data-slide-target="{{ $previous }}"
        aria-label="Slide sebelumnya"
        @if (! $hasPrevious) aria-disabled="true" tabindex="-1" @endif
    >
        <x-presentation.icon name="chevron-left" :size="20" />
    </a>

    <a
        href="{{ route('presentation.show', ['slide' => $next]) }}"
        class="toolbar-button"
        data-slide-next
        data-slide-target="{{ $next }}"
        aria-label="Slide berikutnya"
        @if (! $hasNext) aria-disabled="true" tabindex="-1" @endif
    >
        <x-presentation.icon name="chevron-right" :size="20" />
    </a>

    <span class="toolbar-divider" aria-hidden="true"></span>

    <span class="toolbar-counter" data-slide-counter>
        {{ str_pad((string) $activeSlide, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) }}
    </span>

    <div
        class="toolbar-progress"
        data-progress
        role="progressbar"
        aria-label="Posisi slide"
        aria-valuemin="1"
        aria-valuemax="{{ $totalSlides }}"
        aria-valuenow="{{ $activeSlide }}"
        aria-valuetext="Slide {{ $activeSlide }} dari {{ $totalSlides }}"
    >
        <span class="toolbar-progress__bar" data-progress-bar style="width: {{ ($activeSlide / $totalSlides) * 100 }}%"></span>
    </div>

    <span class="toolbar-divider" aria-hidden="true"></span>

    <button
        type="button"
        class="toolbar-button toolbar-sidebar-toggle"
        data-sidebar-toggle
        aria-label="Buka daftar slide"
        aria-expanded="false"
        aria-controls="slide-sidebar"
    >
        <x-presentation.icon name="menu" :size="20" />
    </button>

    <button
        type="button"
        class="toolbar-button"
        data-fullscreen
        aria-label="Masuk layar penuh"
        aria-pressed="false"
    >
        <x-presentation.icon name="maximize" :size="20" data-fullscreen-icon="maximize" />
        <x-presentation.icon name="minimize" :size="20" data-fullscreen-icon="minimize" class="hidden" />
    </button>
</div>
