@extends('layouts.app')

@section('title', str_pad((string) $activeSlide, 2, '0', STR_PAD_LEFT) . ' — ' . config('presentation.slides')[$activeSlide - 1]['label'] . ' · ' . config('app.name'))
@section('description', 'Presentasi laporan Praktik Kerja Lapangan oleh I Gusti Ngurah Damar Datta Nararya di PT. Indo Apps Solusindo.')

@php
    $slideViews = [
        1 => '01-cover',
        2 => '02-background',
        3 => '03-company-history',
        4 => '04-company-profile',
        5 => '05-pkl-journey',
        6 => '06-tools',
        7 => '07-laravel-installation',
        8 => '08-uiux-design',
        9 => '09-implementation',
        10 => '10-learning',
        11 => '11-conclusion',
        12 => '12-closing',
    ];
    $totalSlides = count($slides);
@endphp

@section('content')
    <div
        class="presentation-shell"
        id="presentation-shell"
        data-presentation
        data-current-slide="{{ $activeSlide }}"
        data-total-slides="{{ $totalSlides }}"
        data-app-name="{{ config('app.name') }}"
    >
        @include('presentation.partials.sidebar')

        <div class="presentation-stage">
            <header class="mobile-bar">
                <a
                    href="{{ route('presentation.show', ['slide' => 1]) }}"
                    class="flex min-w-0 items-center gap-2 rounded-md"
                    data-slide-target="1"
                    aria-label="Laporan PKL {{ $identity['company'] }} — kembali ke slide 1: Cover"
                >
                    <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-md bg-surface text-primary" aria-hidden="true">
                        <x-presentation.icon name="presentation" :size="18" />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-body-sm font-semibold text-heading">Laporan PKL</span>
                        <span class="block truncate text-caption text-muted-strong">{{ $identity['company'] }}</span>
                    </span>
                </a>

                <span class="text-caption font-semibold tabular-nums text-muted-strong" data-slide-counter aria-hidden="true">
                    {{ str_pad((string) $activeSlide, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) }}
                </span>
            </header>

            <main id="main-content" tabindex="-1" class="presentation-main">
                <div class="slide-stack" data-slide-stack>
                    @foreach ($slides as $slide)
                        <section
                            class="slide-canvas slide-canvas--{{ $slide['id'] }}@if ($slide['number'] === 1) slide-canvas--cover @endif"
                            id="slide-{{ $slide['number'] }}"
                            data-slide-panel
                            data-slide="{{ $slide['number'] }}"
                            data-slide-label="{{ $slide['label'] }}"
                            data-slide-title="{{ $slide['title'] }}"
                            aria-labelledby="slide-{{ $slide['number'] }}-title"
                            @if ($slide['number'] !== $activeSlide) hidden @endif
                        >
                            @include('presentation.slides.' . $slideViews[$slide['number']], ['slide' => $slide])

                            <footer class="slide-folio">
                                <span class="slide-folio__label">{{ $slide['label'] }}</span>
                                <span>{{ str_pad((string) $slide['number'], 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) }}</span>
                            </footer>
                        </section>
                    @endforeach
                </div>
            </main>
        </div>

        <section class="presentation-controls" aria-label="Kontrol presentasi">
            @include('presentation.partials.toolbar')
        </section>
        @include('presentation.partials.live-region')
        @include('presentation.partials.detail-overlays')
    </div>

    @include('presentation.partials.lightbox')
@endsection
