@props([
    'id' => 'chart-' . uniqid(),
    'height' => '300',
])

<div {{ $attributes->merge(['class' => 'chart-wrapper']) }}>
    <canvas id="{{ $id }}" height="{{ $height }}"></canvas>
</div>
