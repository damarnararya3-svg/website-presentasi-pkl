@php($data = config('presentation.background'))
@php($blocks = $data['blocks'])

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-2-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="mt-10 grid gap-8 xl:mt-14 xl:grid-cols-[5fr_7fr] xl:items-start xl:gap-12">
        <div class="flex flex-col gap-8">
            <x-presentation.quote-block source="Inti latar belakang">
                {{ $data['quote'] }}
            </x-presentation.quote-block>

            <div class="flex items-center gap-3 border-t border-border pt-5">
                <span class="inline-flex size-10 items-center justify-center rounded-md bg-surface text-primary" aria-hidden="true">
                    <x-presentation.icon name="file-text" :size="20" />
                </span>
                <p class="max-w-[28ch] text-body-sm text-muted-strong">
                    Empat gagasan ini menjelaskan mengapa PKL menjadi bagian penting dari pendidikan vokasi.
                </p>
            </div>
        </div>

        <div class="grid min-w-0 gap-4 sm:grid-cols-2">
            @foreach ($blocks as $block)
                <article class="content-card">
                    <h2 class="text-h4">{{ $block['label'] }}</h2>
                    <p class="text-body-sm text-body">{{ $block['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</div>
