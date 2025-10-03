@props([
    'label' => '',
    'name' => '',
    'help' => '',
    'error' => '',
])

<div class="field">
    @if($label)
        <label for="{{ $name }}" class="field-label">{{ $label }}</label>
    @endif

    {{ $slot }}

    @if($help)
        <div class="field-help">{{ $help }}</div>
    @endif

    @if($error)
        <div class="field-error">{{ $error }}</div>
    @endif
</div>
