@extends('layouts.main', ['title' => 'Edit Kategori - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('categories.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Edit Kategori</h1>
        <p class="text-muted text-sm">Ubah detail kategori</p>
    </div>

    <!-- Form -->
    <x-card>
        <form id="categoryForm">
            <input type="hidden" name="id" value="{{ $id }}">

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
                    Simpan Perubahan
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('categories.index') }}'">
                    Batal
                </x-button>
            </div>

            <div class="mt-lg pt-lg" style="border-top: 1px solid var(--color-border);">
                <x-button type="button" variant="outline" onclick="confirmDelete()" style="color: var(--color-error); border-color: var(--color-error);">
                    <i class="fas fa-trash"></i>
                    Hapus Kategori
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
    const categoryId = parseInt(form.querySelector('[name="id"]').value);

    // Load existing category data
    const category = window.__state.categories.find(c => c.id === categoryId);

    if (!category) {
        window.showToast('Kategori tidak ditemukan', 'error');
        setTimeout(() => {
            window.location.href = '{{ route("categories.index") }}';
        }, 1500);
        return;
    }

    // Pre-populate form
    form.querySelector('[name="name"]').value = category.name;
    form.querySelector('[name="type"]').value = category.type;
    form.querySelector('[name="active"]').value = category.active ? '1' : '0';

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Get form data
        const formData = {
            id: categoryId,
            name: form.querySelector('[name="name"]').value,
            type: form.querySelector('[name="type"]').value,
            active: form.querySelector('[name="active"]').value === '1'
        };

        // Validation
        if (!formData.name || !formData.type) {
            window.showToast('Harap lengkapi semua field yang wajib diisi', 'error');
            return;
        }

        // Update in state
        const index = window.__state.categories.findIndex(c => c.id === categoryId);
        if (index !== -1) {
            window.__state.categories[index] = formData;
            window.saveState();

            // Show success message and redirect
            window.showToast('Kategori berhasil diperbarui', 'success');
        } else {
            window.showToast('Kategori tidak ditemukan', 'error');
        }
    });
});

function confirmDelete() {
    const categoryId = parseInt(document.querySelector('[name="id"]').value);
    const category = window.__state.categories.find(c => c.id === categoryId);

    window.showConfirmation({
        title: 'Hapus Kategori?',
        text: `Kategori "${category.name}" akan dihapus permanen. Yakin ingin melanjutkan?`,
        icon: 'warning',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }, function() {
        // Remove from state
        window.__state.categories = window.__state.categories.filter(c => c.id !== categoryId);
        window.saveState();

        // Show success and redirect
        window.showToast('Kategori berhasil dihapus', 'success');
    });
}
</script>
@endpush
