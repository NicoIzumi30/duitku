@extends('layouts.main', ['title' => 'Tambah Piutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-md mb-sm">
            <a href="{{ route('lends.index') }}" class="text-muted hover:text-white">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold">Tambah Piutang</h1>
        </div>
        <p class="text-muted text-sm">Catat piutang baru Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form id="lendForm" onsubmit="handleSubmit(event)" enctype="multipart/form-data">
            <!-- Nama Piutang -->
            <x-field
                label="Nama Piutang"
                name="name"
                required
                help="Contoh: Pinjaman Modal Usaha, Pinjaman Uang Kuliah"
            >
                <x-input
                    type="text"
                    name="name"
                    id="name"
                    placeholder="Masukkan nama piutang"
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

            <!-- Peminjam -->
            <x-field
                label="Peminjam"
                name="borrower"
                required
                help="Nama orang yang meminjam uang"
            >
                <x-input
                    type="text"
                    name="borrower"
                    id="borrower"
                    placeholder="Contoh: Andi Wijaya, Ibu Ratna"
                    required
                />
            </x-field>

            <!-- Jatuh Tempo (Opsional) -->
            <x-field
                label="Jatuh Tempo"
                name="dueDate"
                help="Opsional - Tanggal batas pengembalian"
            >
                <x-input
                    type="date"
                    name="dueDate"
                    id="dueDate"
                />
            </x-field>

            <!-- Dana Keluar -->
            <x-field
                label="Dana Keluar"
                name="source"
                required
                help="Dari mana dana pinjaman keluar"
            >
                <x-select name="source" id="source" required>
                    <option value="">Pilih Dana Keluar</option>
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
                    Simpan Piutang
                </x-button>
                <a href="{{ route('lends.index') }}" class="flex-1">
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

    // Create lend object
    const lend = {
        id: Date.now(),
        name: formData.get('name'),
        amount: parseInt(formData.get('amount')),
        date: formData.get('date'),
        borrower: formData.get('borrower'),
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
            lend.photo = e.target.result;
            saveLend(lend);
        };
        reader.readAsDataURL(photoInput.files[0]);
    } else {
        saveLend(lend);
    }
}

function saveLend(lend) {
    // Initialize lends array if not exists
    if (!window.__state.lends) {
        window.__state.lends = [];
    }

    // Add to state
    window.__state.lends.unshift(lend);

    // Save to localStorage
    window.saveState();

    // Show success message
    window.showToast('Piutang berhasil ditambahkan', 'success', 2000);

    // Redirect after delay
    setTimeout(() => {
        window.location.href = '{{ route("lends.index") }}';
    }, 2000);
}
</script>
@endpush
