@props([
    'overline' => null,
    'title' => null,
    'lead' => null,
    'level' => 1,
    'titleId' => null,
])

<header {{ $attributes->merge(['class' => 'max-w-[70ch]']) }}>
    @if ($overline)
        <x-presentation.overline>{{ $overline }}</x-presentation.overline>
    @endif

    @if ($title)
        @if ((int) $level === 1)
            <h1 @if ($titleId) id="{{ $titleId }}" @endif class="mt-2 text-h1">{{ $title }}</h1>
        @else
            <h2 @if ($titleId) id="{{ $titleId }}" @endif class="mt-2 text-h2">{{ $title }}</h2>
        @endif
    @endif

    @if ($lead)
        <p class="mt-4 max-w-[70ch] text-body-lg text-body">{{ $lead }}</p>
    @endif

    {{ $slot }}
</header>
