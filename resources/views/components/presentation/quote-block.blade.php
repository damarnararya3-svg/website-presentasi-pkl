@props(['source' => null])

<blockquote {{ $attributes->merge(['class' => 'quote-block']) }}>
    <p>{{ $slot }}</p>

    @if ($source)
        <footer>{{ $source }}</footer>
    @endif
</blockquote>
