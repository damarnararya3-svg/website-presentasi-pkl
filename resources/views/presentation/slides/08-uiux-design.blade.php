@php($data = config('presentation.uiux'))
@php($figma = app(\App\Support\PresentationAssets::class)->resolve($data['asset']['id']))

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-8-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="mt-10 grid min-w-0 gap-6 xl:mt-12 xl:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
        <figure class="screenshot-frame w-full max-w-[400px] min-w-0 justify-self-center self-start">
            <x-presentation.asset
                :asset="$data['asset']['id']"
                :label="$data['asset']['label']"
                :dimensions="$data['asset']['dimensions']"
                ratio="3 / 4"
                :priority="$activeSlide === 8"
            />
            <figcaption class="px-2 pb-1 pt-0 text-caption text-muted-strong">
                {{ $figma['caption'] ?? 'Satu gambar utama Figma. Placeholder mengikuti rasio aset final.' }}
            </figcaption>
        </figure>

        <aside class="content-card min-w-0" aria-labelledby="karakteristik-heading">
            <div>
                <x-presentation.overline>Karakteristik</x-presentation.overline>
                <h2 id="karakteristik-heading" class="mt-2 text-h4">Arah desain</h2>
            </div>

            <dl class="divide-y divide-border">
                @foreach ($data['characteristics'] as $item)
                    <div class="py-3 first:pt-1 last:pb-0">
                        <dt class="text-caption font-semibold uppercase tracking-[0.08em] text-muted-strong">{{ $item['label'] }}</dt>
                        <dd class="mt-1 text-body-sm text-body">{{ $item['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </aside>
    </div>
</div>
