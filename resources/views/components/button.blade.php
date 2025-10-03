@props([
    'variant' => 'primary', // primary, ghost, outline
    'type' => 'button',
    'full' => false,
])

@php
    $classes = 'btn btn-' . $variant;

    if ($full) {
        $classes .= ' btn-full';
    }
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
