@props([
    'id' => 'modal',
    'title' => 'Modal',
])

<div id="{{ $id }}" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeModal('{{ $id }}')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="text-lg font-bold">{{ $title }}</h3>
            <button type="button" class="modal-close" onclick="closeModal('{{ $id }}')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            {{ $slot }}
        </div>
    </div>
</div>
