@php($data = config('presentation.history'))
@php($events = $data['events'])

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-3-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[66ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="history-rail mt-10 lg:mt-14" role="list" aria-label="Peristiwa perjalanan perusahaan">
        @foreach ($events as $event)
            <div class="history-step" role="listitem">
                <span class="history-step__marker" aria-hidden="true"></span>
                <h2 class="history-step__label">{{ $event['label'] }}</h2>
                <p class="history-step__text">{{ $event['text'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 border-t border-border pt-6 lg:mt-10">
        <x-presentation.quote-block source="Visi PT. Indo Apps Solusindo">
            {{ $data['vision'] }}
        </x-presentation.quote-block>
    </div>
</div>
