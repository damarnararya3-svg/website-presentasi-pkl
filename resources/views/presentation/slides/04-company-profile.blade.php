@php($data = config('presentation.profile'))

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-4-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[62ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="mt-10 grid min-w-0 gap-4 md:grid-cols-2 lg:mt-12">
        @foreach ($data['ctas'] as $cta)
            <a
                href="{{ route('presentation.detail.profile', ['cta' => $cta['id']]) }}"
                class="cta-card cta-card--interactive"
                data-detail-open
                data-detail-type="profile"
                data-detail-id="{{ $cta['id'] }}"
                aria-haspopup="dialog"
                aria-controls="detail-profil-{{ $cta['id'] }}"
            >
                <span class="cta-card__icon" aria-hidden="true">
                    <x-presentation.icon :name="$cta['icon']" :size="22" />
                </span>

                <h2 class="cta-card__title">{{ $cta['label'] }}</h2>
                <p class="cta-card__summary">{{ $cta['summary'] }}</p>

                <div class="cta-card__footer">
                    <x-presentation.badge variant="outline">{{ $cta['meta'] }}</x-presentation.badge>

                    <span class="cta-card__action">
                        Lihat detail
                        <x-presentation.icon name="arrow-right" :size="18" />
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</div>
