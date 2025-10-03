@props([
    'variant' => 'default', // default, hoverable, compact
])

@php
    $classes = 'card';

    if ($variant === 'hoverable') {
        $classes .= ' card-hoverable';
    }

    if ($variant === 'compact') {
        $classes .= ' card-compact';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
