@extends('layouts.main', ['title' => 'Edit Hutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-md mb-sm">
            <a href="#" id="backButton" class="text-muted hover:text-white">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold">Edit Hutang</h1>
        </div>
        <p class="text-muted text-sm">Ubah data hutang Anda</p>
    </div>

    <!-- Loading State -->
    <div id="loadingState">
        <x-card>
            <p class="text-center text-muted">Memuat data...</p>
        </x-card>
    </div>

    <!-- Form -->
    <div id="formContainer" style="display: none;">
        <x-card>
            <form id="debtForm" onsubmit="handleSubmit(event)" enctype="multipart/form-data">
                <!-- Nama Hutang -->
                <x-field
                    label="Nama Hutang"
                    name="name"
                    required
                    help="Contoh: Hutang Modal Usaha, Pinjaman Renovasi Rumah"
                >
                    <x-input
                        type="text"
                        name="name"
                        id="name"
                        placeholder="Masukkan nama hutang"
                        required
                    />
                </x-field>

                <!-- Nominal -->
                <x-field
                    label="Nominal"
                    name="amount"
                    required
                >
                    <x-input
                        type="number"
                        name="amount"
                        id="amount"
                        placeholder="0"
                        required
                        min="0"
                    />
                </x-field>

                <!-- Tanggal Pinjam -->
                <x-field
                    label="Tanggal Pinjam"
                    name="date"
                    required
                >
                    <x-input
                        type="date"
                        name="date"
                        id="date"
                        required
                    />
                </x-field>

                <!-- Pemberi Pinjaman -->
                <x-field
                    label="Pemberi Pinjaman"
                    name="creditor"
                    required
                    help="Nama orang atau lembaga yang memberikan pinjaman"
                >
                    <x-input
                        type="text"
                        name="creditor"
                        id="creditor"
                        placeholder="Contoh: Bank BCA, Budi Santoso"
                        required
                    />
                </x-field>

                <!-- Jatuh Tempo (Opsional) -->
                <x-field
                    label="Jatuh Tempo"
                    name="dueDate"
                    help="Opsional - Tanggal batas pelunasan"
                >
                    <x-input
                        type="date"
                        name="dueDate"
                        id="dueDate"
                    />
                </x-field>

                <!-- Dana Masuk -->
                <x-field
                    label="Dana Masuk"
                    name="source"
                    required
                    help="Kemana dana pinjaman akan masuk"
                >
                    <x-select name="source" id="source" required>
                        <option value="">Pilih Dana Masuk</option>
                        <option value="Bank">Bank</option>
                        <option value="Cash">Cash</option>
                    </x-select>
                </x-field>

                <!-- Deskripsi -->
                <x-field
                    label="Deskripsi"
                    name="description"
                    help="Opsional - Catatan tambahan"
                >
                    <x-textarea
                        name="description"
                        id="description"
                        placeholder="Catatan tambahan (opsional)"
                        rows="3"
                    />
                </x-field>

                <!-- Existing Photo Preview -->
                <div id="existingPhotoContainer" style="display: none;">
                    <x-field
                        label="Foto Bukti Saat Ini"
                        name="existingPhoto"
                    >
                        <div class="relative inline-block">
                            <img id="existingPhoto" src="" alt="Foto Bukti" class="rounded-lg max-w-full h-auto" style="max-height: 200px; border: 1px solid var(--color-border);">
                            <button type="button" onclick="removeExistingPhoto()" class="absolute top-2 right-2 bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </x-field>
                </div>

                <!-- Upload Foto Baru -->
                <x-field
                    label="Upload Foto Baru"
                    name="photo"
                    help="Opsional - Upload foto baru untuk mengganti yang lama"
                >
                    <x-upload
                        name="photo"
                        id="photo"
                        accept="image/*"
                    />
                </x-field>

                <!-- Submit Button -->
                <div class="flex gap-md mt-lg">
                    <x-button type="submit" variant="primary" fullWidth>
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </x-button>
                    <a href="#" id="cancelButton" class="flex-1">
                        <x-button type="button" variant="ghost" fullWidth>
                            Batal
                        </x-button>
                    </a>
                </div>
            </form>
        </x-card>
    </div>

    <!-- Not Found State -->
    <div id="notFoundState" style="display: none;">
        <x-card>
            <div class="text-center py-lg">
                <i class="fas fa-exclamation-triangle text-4xl text-muted mb-md"></i>
                <p class="text-muted mb-md">Data hutang tidak ditemukan</p>
                <a href="{{ route('debts.index') }}">
                    <x-button variant="primary">
                        Kembali ke Daftar Hutang
                    </x-button>
                </a>
            </div>
        </x-card>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Upload preview function
function previewFile(input) {
    const wrapper = input.closest('.upload-wrapper');
    const preview = wrapper.querySelector('.upload-preview');
    const previewImage = wrapper.querySelector('.upload-preview-image');
    const uploadLabel = wrapper.querySelector('.upload-label');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.style.display = 'block';
            uploadLabel.style.display = 'none';
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function removePreview(button) {
    const wrapper = button.closest('.upload-wrapper');
    const input = wrapper.querySelector('.upload-input');
    const preview = wrapper.querySelector('.upload-preview');
    const uploadLabel = wrapper.querySelector('.upload-label');

    input.value = '';
    preview.style.display = 'none';
    uploadLabel.style.display = 'flex';
}

let currentDebt = null;
const debtId = {{ $id }};

document.addEventListener('DOMContentLoaded', function() {
    loadDebtData();
});

function loadDebtData() {
    // Find debt in state
    if (window.__state && window.__state.debts) {
        currentDebt = window.__state.debts.find(d => d.id == debtId);
    }

    if (!currentDebt) {
        document.getElementById('loadingState').style.display = 'none';
        document.getElementById('notFoundState').style.display = 'block';
        return;
    }

    // Populate form
    document.getElementById('name').value = currentDebt.name;
    document.getElementById('amount').value = currentDebt.amount;
    document.getElementById('date').value = currentDebt.date;
    document.getElementById('creditor').value = currentDebt.creditor;
    document.getElementById('dueDate').value = currentDebt.dueDate || '';
    document.getElementById('source').value = currentDebt.source;
    document.getElementById('description').value = currentDebt.description || '';

    // Show existing photo if available
    if (currentDebt.photo) {
        document.getElementById('existingPhoto').src = currentDebt.photo;
        document.getElementById('existingPhotoContainer').style.display = 'block';
    }

    // Update back button
    const showUrl = '{{ route("debts.show", ":id") }}'.replace(':id', debtId);
    document.getElementById('backButton').href = showUrl;
    document.getElementById('cancelButton').href = showUrl;

    // Show form
    document.getElementById('loadingState').style.display = 'none';
    document.getElementById('formContainer').style.display = 'block';
}

function removeExistingPhoto() {
    if (confirm('Hapus foto ini?')) {
        currentDebt.photo = null;
        document.getElementById('existingPhotoContainer').style.display = 'none';
    }
}

function handleSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    // Update debt object
    currentDebt.name = formData.get('name');
    currentDebt.amount = parseInt(formData.get('amount'));
    currentDebt.date = formData.get('date');
    currentDebt.creditor = formData.get('creditor');
    currentDebt.dueDate = formData.get('dueDate') || null;
    currentDebt.source = formData.get('source');
    currentDebt.description = formData.get('description') || '';
    currentDebt.updatedAt = new Date().toISOString();

    // Handle photo upload (store as base64 for demo)
    const photoInput = document.getElementById('photo');
    if (photoInput.files && photoInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            currentDebt.photo = e.target.result;
            updateDebt();
        };
        reader.readAsDataURL(photoInput.files[0]);
    } else {
        updateDebt();
    }
}

function updateDebt() {
    // Update in state
    const debtIndex = window.__state.debts.findIndex(d => d.id == debtId);
    if (debtIndex !== -1) {
        window.__state.debts[debtIndex] = currentDebt;

        // Save to localStorage
        window.saveState();

        // Show success message
        window.showToast('Hutang berhasil diperbarui', 'success', 2000);

        // Redirect after delay
        setTimeout(() => {
            window.location.href = '{{ route("debts.show", ":id") }}'.replace(':id', debtId);
        }, 2000);
    }
}
</script>
@endpush
