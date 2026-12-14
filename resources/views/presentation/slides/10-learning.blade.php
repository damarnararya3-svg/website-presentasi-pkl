@php($data = config('presentation.learning'))

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-10-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="mt-10 grid min-w-0 gap-5 md:grid-cols-2 lg:mt-12">
        <section class="learning-card" aria-labelledby="pembelajaran-teknis">
            <div class="learning-card__header">
                <span class="learning-card__icon" aria-hidden="true">
                    <x-presentation.icon name="code" :size="22" />
                </span>
                <div>
                    <x-presentation.badge variant="outline">Teknis</x-presentation.badge>
                    <h2 id="pembelajaran-teknis" class="mt-2 text-h4">Pembelajaran teknis</h2>
                </div>
            </div>

            <ul class="mt-5 space-y-4">
                @foreach ($data['technical'] as $item)
                    <li class="flex gap-3">
                        <span class="learning-card__bullet" aria-hidden="true">
                            <x-presentation.icon name="check" :size="14" />
                        </span>
                        <span class="text-body-sm text-body">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="learning-card" aria-labelledby="pembelajaran-nonteknis">
            <div class="learning-card__header">
                <span class="learning-card__icon" aria-hidden="true">
                    <x-presentation.icon name="users" :size="22" />
                </span>
                <div>
                    <x-presentation.badge variant="outline">Nonteknis</x-presentation.badge>
                    <h2 id="pembelajaran-nonteknis" class="mt-2 text-h4">Pembelajaran nonteknis</h2>
                </div>
            </div>

            <ul class="mt-5 space-y-4">
                @foreach ($data['nontechnical'] as $item)
                    <li class="flex gap-3">
                        <span class="learning-card__bullet" aria-hidden="true">
                            <x-presentation.icon name="check" :size="14" />
                        </span>
                        <span class="text-body-sm text-body">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</div>
