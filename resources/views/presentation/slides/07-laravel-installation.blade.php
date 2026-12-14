@php($data = config('presentation.installation'))

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-7-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="process-rail mt-10 lg:mt-12" role="list" aria-label="Tahapan proses instalasi Laravel">
        @foreach ($data['steps'] as $step)
            <div class="process-card" role="listitem">
                <span class="process-card__step">Tahap {{ str_pad((string) $step['index'], 2, '0', STR_PAD_LEFT) }}</span>

                <div class="process-card__media">
                    <x-presentation.asset
                        class="h-full"
                        :asset="$step['asset']"
                        :index="$step['index']"
                        label="Foto tahap belum tersedia"
                        dimensions="4:3"
                        :priority="$activeSlide === 7 && $step['index'] === 1"
                    />
                </div>

                <h2 class="mt-3 text-[16px] font-semibold text-heading">{{ $step['title'] ?? 'Judul tahap belum tersedia' }}</h2>
                <p class="mt-1 text-caption text-muted-strong">{{ $step['description'] ?? 'Deskripsi tahap belum tersedia.' }}</p>
            </div>
        @endforeach
    </div>

    <p class="mt-5 flex items-center gap-2 text-caption text-muted-strong">
        <x-presentation.icon name="image" :size="15" />
        Nama dan fungsi tools mengikuti dokumentasi tangkapan layar.
    </p>
</div>
