@extends('layouts.app')

@section('title', $title . ' · ' . config('app.name'))
@section('description', $lead)

@section('content')
    <div class="detail-page">
        <header class="detail-page__bar">
            <a href="{{ route('presentation.show', ['slide' => $slide]) }}" class="btn btn-secondary">
                <x-presentation.icon name="arrow-left" :size="18" />
                Kembali ke presentasi
            </a>

            <span class="text-caption font-semibold uppercase tracking-[0.08em] text-muted-strong">
                Detail materi
            </span>
        </header>

        <main id="main-content" tabindex="-1" class="detail-page__main">
            <article class="detail-page__article">
                <header class="max-w-[72ch]">
                    <x-presentation.overline>{{ $overline }}</x-presentation.overline>
                    <h1 class="mt-3 font-serif text-h1">{{ $title }}</h1>
                    <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $lead }}</p>
                </header>

                <div class="mt-10">
                    @if ($kind === 'profile')
                        @include('presentation.details.profile', ['id' => $id, 'prefix' => $prefix])
                    @else
                        @include('presentation.details.month', ['monthId' => $id, 'prefix' => $prefix])
                    @endif
                </div>

                <footer class="mt-10 border-t border-border pt-6">
                    <a href="{{ route('presentation.show', ['slide' => $slide]) }}" class="btn btn-primary">
                        <x-presentation.icon name="arrow-left" :size="18" />
                        Kembali ke slide {{ str_pad((string) $slide, 2, '0', STR_PAD_LEFT) }}
                    </a>
                </footer>
            </article>
        </main>
    </div>

    @include('presentation.partials.lightbox')
@endsection
