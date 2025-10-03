@props([
    'type' => 'text',
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'error' => false,
])

@php
    $classes = 'input';

    if ($error) {
        $classes .= ' input-error';
    }
@endphp

<input
    type="{{ $type }}"
    name="{{ $name }}"
    value="{{ old($name, $value) }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => $classes]) }}
>
