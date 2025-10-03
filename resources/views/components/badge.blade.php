@props([
    'status' => 'default', // default, ongoing, paid, returned
])

@php
    $statusColors = [
        'ongoing' => 'background: #854d0e; color: #fef3c7;',
        'paid' => 'background: #166534; color: #dcfce7;',
        'returned' => 'background: #1e40af; color: #dbeafe;',
        'default' => 'background: var(--color-border); color: var(--color-text);',
    ];

    $style = $statusColors[$status] ?? $statusColors['default'];
@endphp

<span {{ $attributes->merge(['style' => $style . ' padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 500;']) }}>
    {{ $slot }}
</span>
