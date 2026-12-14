@php
    $totalSlides = count($slides);
@endphp

<aside
    id="slide-sidebar"
    class="presentation-sidebar"
    data-sidebar
    aria-label="Panel daftar slide"
>
    <div class="sidebar-inner">
        <div class="sidebar-header">
            <a
                href="{{ route('presentation.show', ['slide' => 1]) }}"
                class="flex min-w-0 items-center gap-3 rounded-md"
                data-slide-target="1"
                aria-label="Laporan PKL, presentasi 12 slide — kembali ke slide 1: Cover"
            >
                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-md bg-surface-raised text-primary shadow-sm" aria-hidden="true">
                    <x-presentation.icon name="presentation" :size="20" />
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-body-sm font-semibold text-heading">Laporan PKL</span>
                    <span class="block truncate text-caption text-muted-strong">Presentasi 12 slide</span>
                </span>
            </a>

            <button
                type="button"
                class="sidebar-close toolbar-button"
                data-sidebar-close
                aria-label="Tutup daftar slide"
            >
                <x-presentation.icon name="x" :size="20" />
            </button>
        </div>

        <div class="flex items-baseline justify-between gap-2 border-t border-border pt-4">
            <x-presentation.overline>Daftar Slide</x-presentation.overline>
            <span class="text-caption font-semibold tabular-nums text-muted-strong">{{ str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) }} slide</span>
        </div>

        <nav class="sidebar-scroll" aria-label="Daftar slide">
            @foreach ($slides as $slide)
                <a
                    href="{{ route('presentation.show', ['slide' => $slide['number']]) }}"
                    class="thumbnail-item"
                    data-slide-target="{{ $slide['number'] }}"
                    aria-label="{{ str_pad((string) $slide['number'], 2, '0', STR_PAD_LEFT) }} {{ $slide['short'] }} — buka slide {{ $slide['number'] }}"
                    @if ($slide['number'] === $activeSlide) aria-current="page" @endif
                >
                    <span class="thumbnail-preview">
                        <x-presentation.thumbnail-preview :preview="$slide['preview']" />
                    </span>

                    <span class="thumbnail-meta">
                        <span class="thumbnail-number">{{ str_pad((string) $slide['number'], 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="thumbnail-label">{{ $slide['short'] }}</span>
                    </span>
                </a>
            @endforeach
        </nav>

        <div class="mt-auto border-t border-border pt-4">
            <p class="text-caption font-semibold text-heading">Periode PKL</p>
            <p class="mt-1 text-caption text-muted-strong">{{ $identity['period'] }}</p>
            <p class="mt-3 text-caption text-muted-strong">{{ $identity['company'] }}</p>
        </div>
    </div>
</aside>

<div class="sidebar-backdrop" data-sidebar-backdrop hidden></div>
