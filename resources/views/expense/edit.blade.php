@extends('layouts.main', ['title' => 'Edit Pengeluaran - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('expense.show', $id) }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Edit Pengeluaran</h1>
        <p class="text-muted text-sm">Ubah data pengeluaran Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form id="expenseForm">
            <x-field label="Nama Pengeluaran" name="name">
                <x-input
                    type="text"
                    name="name"
                    placeholder="Contoh: Gaji Bulanan"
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
const expenseId = {{ $id }};
let originalIncome = null;

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('expenseForm');

    // Load existing data
    loadIncomeData();

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const newAmount = parseFloat(form.querySelector('[name="amount"]').value);
        const newSource = form.querySelector('[name="source"]').value;

        // Find transaction
        const index = window.__state.transactions.findIndex(t => t.id === expenseId);
        if (index === -1) return;

        const oldItem = window.__state.transactions[index];

        // Revert old balance (kembalikan karena pengeluaran lama dihapus)
        if (oldItem.source === 'Bank') {
            window.__state.bank += oldItem.amount;
        } else if (oldItem.source === 'Cash') {
            window.__state.cash += oldItem.amount;
        }

        // Update transaction
        window.__state.transactions[index] = {
            ...oldItem,
            name: form.querySelector('[name="name"]').value,
            date: form.querySelector('[name="date"]').value,
            amount: newAmount,
            category: form.querySelector('[name="category"]').value,
            source: newSource,
            description: form.querySelector('[name="description"]').value,
        };

        // Apply new balance (kurangi untuk pengeluaran baru)
        if (newSource === 'Bank') {
            window.__state.bank -= newAmount;
        } else if (newSource === 'Cash') {
            window.__state.cash -= newAmount;
        }

        // Save to localStorage
        window.saveState();

        // Show notification
        if (typeof Notify !== 'undefined') {
            new Notify({
                status: 'success',
                title: 'Berhasil',
                text: 'Pengeluaran berhasil diperbarui',
                effect: 'fade',
                speed: 300,
                autoclose: true,
                autotimeout: 2000
            });
        }

        // Redirect after short delay
        setTimeout(() => {
            window.location.href = '{{ route("expense.show", $id) }}';
        }, 1000);
    });
});

function loadIncomeData() {
    const form = document.getElementById('expenseForm');

    if (window.__state && window.__state.transactions) {
        originalIncome = window.__state.transactions.find(t => t.id === expenseId && t.type === 'expense');
    }

    if (!originalIncome) {
        // Dummy fallback
        originalIncome = {
            id: expenseId,
            name: 'Gaji Bulanan',
            amount: 5000000,
            category: 'Gaji',
            date: '2025-10-01',
            description: 'Gaji bulan Oktober',
            source: 'Bank',
        };
    }

    // Populate form
    form.querySelector('[name="name"]').value = originalIncome.name;
    form.querySelector('[name="date"]').value = originalIncome.date;
    form.querySelector('[name="amount"]').value = originalIncome.amount;
    form.querySelector('[name="category"]').value = originalIncome.category;
    form.querySelector('[name="source"]').value = originalIncome.source;
    form.querySelector('[name="description"]').value = originalIncome.description || '';
}
</script>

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
