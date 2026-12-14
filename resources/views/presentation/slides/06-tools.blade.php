@php($data = config('presentation.tools'))

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-6-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="process-rail process-rail--uniform mt-10 lg:mt-12" role="list" aria-label="Aplikasi dan tools">
        @foreach ($data['slots'] as $slot)
            <div class="process-card" role="listitem">
                <span class="process-card__step">Tool {{ str_pad((string) $slot['index'], 2, '0', STR_PAD_LEFT) }}</span>

                <div class="process-card__media">
                    <x-presentation.asset
                        class="h-full"
                        :asset="$slot['asset']"
                        :index="$slot['index']"
                        label="Foto dokumentasi belum tersedia"
                        :dimensions="$slot['dimensions']"
                        :priority="$activeSlide === 6 && $slot['index'] === 1"
                    />
                </div>

                <h2 class="mt-3 text-[16px] font-semibold text-heading">{{ $slot['name'] }}</h2>
                <p class="mt-1 text-caption text-muted-strong">{{ $slot['note'] }}</p>
            </div>
        @endforeach
    </div>

    <p class="mt-5 flex items-center gap-2 text-caption text-muted-strong">
        <x-presentation.icon name="image" :size="15" />
        Nama dan fungsi tools mengikuti dokumentasi tangkapan layar.
    </p>
</div>
