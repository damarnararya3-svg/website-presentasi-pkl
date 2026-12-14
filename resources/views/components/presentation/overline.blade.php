@props(['as' => 'p'])

<{{ $as }} {{ $attributes->merge(['class' => 'overline']) }}>{{ $slot }}</{{ $as }}>
