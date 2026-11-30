@props(['name', 'variant' => 'outline'])

@php
    $classes = Flux::classes('shrink-0')->add(match ($variant) {
        'outline', 'solid' => '[:where(&)]:size-6',
        'mini' => '[:where(&)]:size-5',
        'micro' => '[:where(&)]:size-4',
    });
@endphp

<x-icon :name="$name" {{ $attributes->class($classes) }} />
