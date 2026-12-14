@php($data = config('presentation.conclusion'))

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-11-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <section class="conclusion-panel mt-9 lg:mt-10" aria-labelledby="kesimpulan-heading">
        <div class="conclusion-panel__intro">
            <h2 id="kesimpulan-heading" class="font-serif text-h2">Kesimpulan</h2>
            <x-presentation.badge variant="outline">3 inti pesan</x-presentation.badge>
        </div>

        <ol class="conclusion-list">
            @foreach ($data['points'] as $point)
                <li class="conclusion-item">
                    <span class="conclusion-index" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <p class="conclusion-text">{{ $point }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="mt-6 grid min-w-0 gap-4 md:grid-cols-2">
        @foreach ($data['suggestions'] as $suggestion)
            <section class="content-card" aria-labelledby="saran-{{ $loop->index }}">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-10 items-center justify-center rounded-md bg-surface text-primary" aria-hidden="true">
                        <x-presentation.icon :name="$loop->first ? 'landmark' : 'folder'" :size="20" />
                    </span>
                    <h2 id="saran-{{ $loop->index }}" class="text-h4">{{ $suggestion['title'] }}</h2>
                </div>

                <ul class="mt-1 space-y-3">
                    @foreach ($suggestion['items'] as $item)
                        <li class="flex gap-2 text-body-sm text-body">
                            <span class="mt-2 size-1.5 shrink-0 rounded-full bg-soft-rose" aria-hidden="true"></span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</div>
