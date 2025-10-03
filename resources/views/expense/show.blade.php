@extends('layouts.main', ['title' => 'Detail Pengeluaran - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('expense.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Detail Pengeluaran</h1>
        <p class="text-muted text-sm">Informasi lengkap pengeluaran</p>
    </div>

    <!-- Detail Card -->
    <x-card class="mb-lg">
        <div class="mb-lg">
            <h2 class="text-xl font-bold mb-sm" id="detailName">-</h2>
            <div class="text-2xl font-bold" style="color: var(--color-error);" id="detailAmount">Rp 0</div>
        </div>

        <div class="grid-2 mb-lg">
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Tanggal</div>
                <div id="detailDate">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Kategori</div>
                <div id="detailCategory">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Sumber Dana</div>
                <div id="detailSource">-</div>
            </div>
        </div>

        <div class="mb-lg" id="descriptionSection" style="display: none;">
            <div class="text-sm text-muted mb-xs">Deskripsi</div>
            <p id="detailDescription">-</p>
        </div>

        <div id="photoSection" style="display: none;">
            <div class="text-sm text-muted mb-xs">Foto Bukti</div>
            <img src="" alt="Bukti" id="detailPhoto" style="max-width: 100%; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        </div>
    </x-card>

    <!-- Actions -->
    <div class="flex gap-md">
        <x-button variant="primary" onclick="editExpense()">
            <i class="fas fa-edit"></i>
            Edit
        </x-button>

        <x-button variant="outline" onclick="deleteExpense()" style="border-color: var(--color-error); color: var(--color-error);">
            <i class="fas fa-trash"></i>
            Hapus
        </x-button>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<x-modal id="deleteModal" title="Konfirmasi Hapus">
    <p class="mb-lg">Apakah Anda yakin ingin menghapus pengeluaran ini? Aksi ini tidak dapat dibatalkan.</p>
    <div class="flex gap-md">
        <x-button variant="primary" onclick="confirmDelete()" style="background: var(--color-error);">
            Ya, Hapus
        </x-button>
        <x-button variant="ghost" onclick="closeModal('deleteModal')">
            Batal
        </x-button>
    </div>
</x-modal>
@endsection

@push('scripts')
<script>
let currentExpense = null;
const expenseId = {{ $id }};

document.addEventListener('DOMContentLoaded', function() {
    loadExpenseDetail();
});

function loadExpenseDetail() {
    // Load from state
    if (window.__state && window.__state.transactions) {
        currentExpense = window.__state.transactions.find(t => t.id === expenseId && t.type === 'expense');
    }

    // Fallback dummy data
    if (!currentExpense) {
        currentExpense = {
            id: expenseId,
            name: 'Belanja Bulanan',
            amount: 1500000,
            category: 'Makanan',
            date: '2025-10-01',
            description: 'Belanja groceries bulanan',
            source: 'Cash',
            photo: null
        };
    }

    // Populate detail
    document.getElementById('detailName').textContent = currentExpense.name;
    document.getElementById('detailAmount').textContent = window.formatRupiah(currentExpense.amount);
    document.getElementById('detailDate').textContent = formatDate(currentExpense.date);
    document.getElementById('detailCategory').textContent = currentExpense.category;
    document.getElementById('detailSource').textContent = currentExpense.source;

    if (currentExpense.description) {
        document.getElementById('detailDescription').textContent = currentExpense.description;
        document.getElementById('descriptionSection').style.display = 'block';
    }

    if (currentExpense.photo) {
        document.getElementById('detailPhoto').src = currentExpense.photo;
        document.getElementById('photoSection').style.display = 'block';
    }
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

function editExpense() {
    window.location.href = '{{ route("expense.edit", $id) }}';
}

function deleteExpense() {
    openModal('deleteModal');
}

function confirmDelete() {
    if (!window.__state || !window.__state.transactions) return;

    // Remove from transactions
    const index = window.__state.transactions.findIndex(t => t.id === expenseId);
    if (index > -1) {
        const item = window.__state.transactions[index];

        // Revert balance (kembalikan saldo karena pengeluaran dihapus)
        if (item.source === 'Bank') {
            window.__state.bank += item.amount;
        } else if (item.source === 'Cash') {
            window.__state.cash += item.amount;
        }

        window.__state.transactions.splice(index, 1);
        window.saveState();
    }

    if (typeof Notify !== 'undefined') {
        new Notify({
            status: 'success',
            title: 'Berhasil',
            text: 'Pengeluaran berhasil dihapus',
            effect: 'fade',
            speed: 300,
            autoclose: true,
            autotimeout: 2000
        });
    }

    setTimeout(() => {
        window.location.href = '{{ route("expense.index") }}';
    }, 1000);
}

function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'block';
    }
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'none';
    }
}
</script>
@endpush
