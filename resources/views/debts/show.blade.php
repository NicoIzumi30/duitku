@extends('layouts.main', ['title' => 'Detail Hutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('debts.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Detail Hutang</h1>
        <p class="text-muted text-sm">Informasi lengkap hutang</p>
    </div>

    <!-- Detail Card -->
    <x-card class="mb-lg">
        <div class="mb-md">
            <h2 class="text-xl font-bold mb-sm" id="debtName">-</h2>
            <span id="statusBadge" class="badge"></span>
        </div>

        <div class="mb-lg">
            <div class="text-2xl font-bold" style="color: #ef4444;" id="debtAmount">Rp 0</div>
        </div>

        <div class="grid-2 mb-lg">
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Pemberi Pinjaman</div>
                <div id="debtCreditor">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Tanggal Pinjam</div>
                <div id="debtDate">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Jatuh Tempo</div>
                <div id="debtDueDate">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Dana Masuk</div>
                <div id="debtSource">-</div>
            </div>
        </div>

        <div class="mb-lg" id="descriptionSection" style="display: none;">
            <div class="text-sm text-muted mb-xs">Deskripsi</div>
            <p id="debtDescription">-</p>
        </div>

        <div id="photoSection" style="display: none;">
            <div class="text-sm text-muted mb-xs">Foto Bukti</div>
            <img src="" alt="Bukti" id="debtPhoto" style="max-width: 100%; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        </div>
    </x-card>

    <!-- Actions -->
    <div class="flex gap-md mb-md">
        <x-button variant="primary" onclick="editDebt()">
            <i class="fas fa-edit"></i>
            Edit
        </x-button>

        <div id="lunasButtonContainer">
            <x-button variant="outline" onclick="markAsPaid()">
                <i class="fas fa-check-circle"></i>
                 Lunas
            </x-button>
        </div>

        <x-button variant="outline" onclick="deleteDebt()" style="border-color: var(--color-error); color: var(--color-error);">
            <i class="fas fa-trash"></i>
            Hapus
        </x-button>
    </div>

    <!-- Warning Note -->
    <x-card>
        <div class="flex gap-sm text-sm">
            <i class="fas fa-info-circle text-muted" style="margin-top: 2px;"></i>
            <div class="text-muted">
                <strong>Catatan:</strong> Pada versi final, disarankan hutang yang sudah lunas tidak dapat dihapus untuk menjaga integritas data historis.
            </div>
        </div>
    </x-card>
</div>
@endsection

@push('scripts')
<script>
let currentDebt = null;
const debtId = {{ $id }};

document.addEventListener('DOMContentLoaded', function() {
    loadDebtDetail();
});

function loadDebtDetail() {
    // Find debt in state
    if (window.__state && window.__state.debts) {
        currentDebt = window.__state.debts.find(d => d.id == debtId);
    }

    if (!currentDebt) {
        // Show not found - redirect to index
        window.showToast('Data hutang tidak ditemukan', 'error', 2000);
        setTimeout(() => {
            window.location.href = '{{ route("debts.index") }}';
        }, 2000);
        return;
    }

    // Populate data
    document.getElementById('debtName').textContent = currentDebt.name;
    document.getElementById('debtAmount').textContent = window.formatRupiah(currentDebt.amount);
    document.getElementById('debtCreditor').textContent = currentDebt.creditor;
    document.getElementById('debtDate').textContent = formatDate(currentDebt.date);
    document.getElementById('debtDueDate').textContent = currentDebt.dueDate ? formatDate(currentDebt.dueDate) : '-';
    document.getElementById('debtSource').textContent = currentDebt.source;

    // Description
    if (currentDebt.description) {
        document.getElementById('debtDescription').textContent = currentDebt.description;
        document.getElementById('descriptionSection').style.display = 'block';
    }

    // Photo
    if (currentDebt.photo) {
        document.getElementById('debtPhoto').src = currentDebt.photo;
        document.getElementById('photoSection').style.display = 'block';
    }

    // Status badge
    const statusBadge = document.getElementById('statusBadge');
    if (currentDebt.status === 'paid') {
        statusBadge.className = 'badge badge-success';
        statusBadge.textContent = 'Lunas';
        // Hide Lunas button if already paid
        document.getElementById('lunasButtonContainer').style.display = 'none';
    } else {
        statusBadge.className = 'badge badge-ongoing';
        statusBadge.textContent = 'Berlangsung';
    }
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

function editDebt() {
    window.location.href = '{{ route("debts.edit", ":id") }}'.replace(':id', debtId);
}

function markAsPaid() {
    window.showConfirmation({
        title: 'Tandai sebagai Lunas',
        text: `Apakah hutang "${currentDebt.name}" sudah lunas?`,
        icon: 'question',
        confirmButtonText: 'Ya, Lunas',
        cancelButtonText: 'Batal'
    }, function() {
        // Update status in state
        const debtIndex = window.__state.debts.findIndex(d => d.id == debtId);
        if (debtIndex !== -1) {
            window.__state.debts[debtIndex].status = 'paid';
            window.__state.debts[debtIndex].paidAt = new Date().toISOString();

            // Save to localStorage
            window.saveState();

            // Show success and reload
            window.showToast('Hutang berhasil ditandai lunas', 'success', 2000);

            setTimeout(() => {
                window.location.reload();
            }, 2000);
        }
    });
}

function deleteDebt() {
    window.showConfirmation({
        title: 'Hapus Hutang',
        text: `Apakah Anda yakin ingin menghapus hutang "${currentDebt.name}"? Aksi ini tidak dapat dibatalkan.`,
        icon: 'warning',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626'
    }, function() {
        // Remove from state
        const debtIndex = window.__state.debts.findIndex(d => d.id == debtId);
        if (debtIndex !== -1) {
            window.__state.debts.splice(debtIndex, 1);

            // Save to localStorage
            window.saveState();

            // Show success and redirect
            window.showToast('Hutang berhasil dihapus', 'success', 2000);

            setTimeout(() => {
                window.location.href = '{{ route("debts.index") }}';
            }, 2000);
        }
    });
}
</script>
@endpush
