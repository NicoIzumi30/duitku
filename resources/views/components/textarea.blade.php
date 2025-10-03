@props([
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'error' => false,
])

@php
    $classes = 'textarea';
    if ($error) {
        $classes .= ' input-error';
    }
@endphp

<textarea
    name="{{ $name }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => $classes]) }}
>{{ old($name, $value) }}</textarea>
