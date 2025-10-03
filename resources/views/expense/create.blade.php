@extends('layouts.main', ['title' => 'Tambah Pengeluaran - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('expense.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Tambah Pengeluaran</h1>
        <p class="text-muted text-sm">Catat pengeluaran baru Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form id="expenseForm">
            <x-field label="Nama Pengeluaran" name="name">
                <x-input
                    type="text"
                    name="name"
                    placeholder="Contoh: Belanja Bulanan"
                    required
                />
            </x-field>

            <x-field label="Tanggal" name="date">
                <x-input
                    type="date"
                    name="date"
                    required
                />
            </x-field>

            <x-field label="Nominal" name="amount">
                <x-input
                    type="number"
                    name="amount"
                    placeholder="0"
                    min="0"
                    step="1000"
                    required
                />
            </x-field>

            <x-field label="Kategori" name="category">
                <x-select name="category" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Transport">Transport</option>
                    <option value="Utilitas">Utilitas</option>
                    <option value="Hiburan">Hiburan</option>
                    <option value="Belanja">Belanja</option>
                    <option value="Lainnya">Lainnya</option>
                </x-select>
            </x-field>

            <x-field label="Sumber Dana" name="source" help="Dari mana pengeluaran ini keluar">
                <x-select name="source" required>
                    <option value="">Pilih Sumber</option>
                    <option value="Bank">Bank</option>
                    <option value="Cash">Cash (Tunai)</option>
                </x-select>
            </x-field>

            <x-field label="Deskripsi (Opsional)" name="description">
                <x-textarea
                    name="description"
                    placeholder="Tambahkan catatan..."
                />
            </x-field>

            <x-field label="Upload Foto (Opsional)" name="photo">
                <x-upload name="photo" label="Klik atau seret foto bukti" accept="image/*" />
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-save"></i>
                    Simpan
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('expense.index') }}'">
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
    const form = document.getElementById('expenseForm');

    // Set default date to today
    const dateInput = form.querySelector('[name="date"]');
    dateInput.value = new Date().toISOString().split('T')[0];

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = {
            id: Date.now(),
            type: 'expense',
            name: form.querySelector('[name="name"]').value,
            date: form.querySelector('[name="date"]').value,
            amount: parseFloat(form.querySelector('[name="amount"]').value),
            category: form.querySelector('[name="category"]').value,
            source: form.querySelector('[name="source"]').value,
            description: form.querySelector('[name="description"]').value,
            photo: null // File upload akan ditambahkan kemudian
        };

        // Initialize transactions array if not exists
        if (!window.__state.transactions) {
            window.__state.transactions = [];
        }

        // Add to transactions
        window.__state.transactions.push(formData);

        // Update balance based on source (KURANGI untuk pengeluaran)
        if (formData.source === 'Bank') {
            window.__state.bank -= formData.amount;
        } else if (formData.source === 'Cash') {
            window.__state.cash -= formData.amount;
        }

        // Save to localStorage
        window.saveState();

        // Show notification
        if (typeof Notify !== 'undefined') {
            new Notify({
                status: 'success',
                title: 'Berhasil',
                text: 'Pengeluaran berhasil ditambahkan',
                effect: 'fade',
                speed: 300,
                autoclose: true,
                autotimeout: 2000
            });
        }

        // Redirect after short delay
        setTimeout(() => {
            window.location.href = '{{ route("expense.index") }}';
        }, 1000);
    });
});

function previewFile(input) {
    const wrapper = input.closest('.upload-wrapper');
    const preview = wrapper.querySelector('.upload-preview');
    const previewImage = wrapper.querySelector('.upload-preview-image');
    const label = wrapper.querySelector('.upload-label');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.style.display = 'block';
            label.style.display = 'none';
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function removePreview(button) {
    const wrapper = button.closest('.upload-wrapper');
    const preview = wrapper.querySelector('.upload-preview');
    const input = wrapper.querySelector('.upload-input');
    const label = wrapper.querySelector('.upload-label');

    input.value = '';
    preview.style.display = 'none';
    label.style.display = 'block';
}
</script>
@endpush
