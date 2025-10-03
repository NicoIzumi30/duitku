@extends('layouts.main', ['title' => 'Tambah Hutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-md mb-sm">
            <a href="{{ route('debts.index') }}" class="text-muted hover:text-white">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold">Tambah Hutang</h1>
        </div>
        <p class="text-muted text-sm">Catat hutang baru Anda</p>
    </div>

    <!-- Form -->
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

            <!-- Upload Foto -->
            <x-field
                label="Foto Bukti"
                name="photo"
                help="Opsional - Upload foto nota, kontrak, atau bukti lainnya"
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
                    Simpan Hutang
                </x-button>
                <a href="{{ route('debts.index') }}" class="flex-1">
                    <x-button type="button" variant="ghost" fullWidth>
                        Batal
                    </x-button>
                </a>
            </div>
        </form>
    </x-card>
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

// Set default date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').value = today;
});

function handleSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    // Create debt object
    const debt = {
        id: Date.now(),
        name: formData.get('name'),
        amount: parseInt(formData.get('amount')),
        date: formData.get('date'),
        creditor: formData.get('creditor'),
        dueDate: formData.get('dueDate') || null,
        source: formData.get('source'),
        description: formData.get('description') || '',
        status: 'ongoing',
        createdAt: new Date().toISOString()
    };

    // Handle photo upload (store as base64 for demo)
    const photoInput = document.getElementById('photo');
    if (photoInput.files && photoInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            debt.photo = e.target.result;
            saveDebt(debt);
        };
        reader.readAsDataURL(photoInput.files[0]);
    } else {
        saveDebt(debt);
    }
}

function saveDebt(debt) {
    // Initialize debts array if not exists
    if (!window.__state.debts) {
        window.__state.debts = [];
    }

    // Add to state
    window.__state.debts.unshift(debt);

    // Save to localStorage
    window.saveState();

    // Show success message
    window.showToast('Hutang berhasil ditambahkan', 'success', 2000);

    // Redirect after delay
    setTimeout(() => {
        window.location.href = '{{ route("debts.index") }}';
    }, 2000);
}
</script>
@endpush
