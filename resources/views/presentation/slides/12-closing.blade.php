@php($data = config('presentation.closing'))

<div class="slide-body flex flex-1 items-center justify-center">
    <div class="closing-panel">
        <span class="closing-panel__mark" aria-hidden="true">
            <x-presentation.icon name="message-circle" :size="24" />
        </span>

        <x-presentation.overline>Closing / Diskusi</x-presentation.overline>
        <h1 id="slide-12-title" class="mt-4 font-serif text-display">{{ $slide['title'] }}</h1>

        <p class="mt-5 text-body-lg text-body">{{ $data['message'] }}</p>

        <div class="closing-panel__rule" aria-hidden="true"></div>

        <h2 class="text-h2">{{ $data['question'] }}</h2>
        <p class="mt-3 text-body text-muted-strong">{{ $data['invitation'] }}</p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a
                href="{{ route('presentation.show', ['slide' => 1]) }}"
                class="btn btn-secondary"
                data-slide-target="1"
            >
                <x-presentation.icon name="arrow-left" :size="18" />
                Kembali ke Awal
            </a>
        </div>

        <p class="mt-8 text-caption text-muted-strong">
            {{ $identity['presenter'] }} · NIS {{ $identity['nis'] }} · {{ $identity['school'] }}
        </p>
    </div>
</div>
