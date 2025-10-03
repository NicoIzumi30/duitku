@props([
    'name' => '',
    'value' => '',
    'options' => [],
    'error' => false,
])

@php
    $classes = 'select';
    if ($error) {
        $classes .= ' input-error';
    }
@endphp

<select name="{{ $name }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
    @foreach($options as $optValue => $optLabel)
        <option value="{{ $optValue }}" {{ old($name, $value) == $optValue ? 'selected' : '' }}>
            {{ $optLabel }}
        </option>
    @endforeach
</select>
