@extends('layouts.main', ['title' => 'Tambah Kategori - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('categories.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Tambah Kategori</h1>
        <p class="text-muted text-sm">Buat kategori baru untuk transaksi</p>
    </div>

    <!-- Form -->
    <x-card>
        <form id="categoryForm">
            <x-field label="Nama Kategori" name="name">
                <x-input
                    type="text"
                    name="name"
                    placeholder="Contoh: Gaji, Makanan, Transport"
                    required
                />
            </x-field>

            <x-field label="Tipe Kategori" name="type">
                <x-select name="type" required>
                    <option value="">Pilih Tipe</option>
                    <option value="income">Pemasukan</option>
                    <option value="expense">Pengeluaran</option>
                </x-select>
            </x-field>

            <x-field label="Status" name="active">
                <x-select name="active" required>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </x-select>
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-save"></i>
                    Simpan
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('categories.index') }}'">
                    Batal
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('categoryForm');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Get form data
        const formData = {
            id: Date.now(),
            name: form.querySelector('[name="name"]').value,
            type: form.querySelector('[name="type"]').value,
            active: form.querySelector('[name="active"]').value === '1'
        };

        // Validation
        if (!formData.name || !formData.type) {
            window.showToast('Harap lengkapi semua field yang wajib diisi', 'error');
            return;
        }

        // Add to state
        if (!window.__state.categories) {
            window.__state.categories = [];
        }

        window.__state.categories.push(formData);
        window.saveState();

        // Show success message and redirect
        window.showToast('Kategori berhasil ditambahkan', 'success');
    });
});
</script>
@endpush
