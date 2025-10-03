@props([
    'name' => 'file',
    'label' => 'Upload File',
    'accept' => 'image/*',
])

<div class="upload-wrapper" {{ $attributes }}>
    <input
        type="file"
        name="{{ $name }}"
        id="{{ $name }}"
        accept="{{ $accept }}"
        class="upload-input"
        onchange="previewFile(this)"
    >
    <label for="{{ $name }}" class="upload-label">
        <div class="upload-content">
            <i class="fas fa-cloud-upload-alt text-2xl mb-sm" style="color: var(--color-muted);"></i>
            <div class="text-sm text-muted mb-xs">{{ $label }}</div>
            <div class="text-sm text-muted">atau seret file ke sini</div>
        </div>
    </label>
    <div class="upload-preview" style="display: none;">
        <img src="" alt="Preview" class="upload-preview-image">
        <button type="button" class="upload-remove" onclick="removePreview(this)">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
