@extends('layouts.main', ['title' => 'Detail Piutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('lends.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Detail Piutang</h1>
        <p class="text-muted text-sm">Informasi lengkap piutang</p>
    </div>

    <!-- Detail Card -->
    <x-card class="mb-lg">
        <div class="mb-md">
            <h2 class="text-xl font-bold mb-sm" id="lendName">-</h2>
            <span id="statusBadge" class="badge"></span>
        </div>

        <div class="mb-lg">
            <div class="text-2xl font-bold" style="color: #22c55e;" id="lendAmount">Rp 0</div>
        </div>

        <div class="grid-2 mb-lg">
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Peminjam</div>
                <div id="lendBorrower">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Tanggal Pinjam</div>
                <div id="lendDate">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Jatuh Tempo</div>
                <div id="lendDueDate">-</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Dana Keluar</div>
                <div id="lendSource">-</div>
            </div>
        </div>

        <div class="mb-lg" id="descriptionSection" style="display: none;">
            <div class="text-sm text-muted mb-xs">Deskripsi</div>
            <p id="lendDescription">-</p>
        </div>

        <div id="photoSection" style="display: none;">
            <div class="text-sm text-muted mb-xs">Foto Bukti</div>
            <img src="" alt="Bukti" id="lendPhoto" style="max-width: 100%; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        </div>
    </x-card>

    <!-- Actions -->
    <div class="flex gap-md">
        <x-button variant="primary" onclick="editLend()">
            <i class="fas fa-edit"></i>
            Edit
        </x-button>

        <div id="returnButtonContainer">
            <x-button variant="outline" onclick="markAsReturned()">
                <i class="fas fa-check-circle"></i>
                 Kembali
            </x-button>
        </div>

        <x-button variant="outline" onclick="deleteLend()" style="border-color: var(--color-error); color: var(--color-error);">
            <i class="fas fa-trash"></i>
            Hapus
        </x-button>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentLend = null;
const lendId = {{ $id }};

document.addEventListener('DOMContentLoaded', function() {
    loadLendDetail();
});

function loadLendDetail() {
    // Find lend in state
    if (window.__state && window.__state.lends) {
        currentLend = window.__state.lends.find(l => l.id == lendId);
    }

    if (!currentLend) {
        // Show not found - redirect to index
        window.showToast('Data piutang tidak ditemukan', 'error', 2000);
        setTimeout(() => {
            window.location.href = '{{ route("lends.index") }}';
        }, 2000);
        return;
    }

    // Populate data
    document.getElementById('lendName').textContent = currentLend.name;
    document.getElementById('lendAmount').textContent = window.formatRupiah(currentLend.amount);
    document.getElementById('lendBorrower').textContent = currentLend.borrower;
    document.getElementById('lendDate').textContent = formatDate(currentLend.date);
    document.getElementById('lendDueDate').textContent = currentLend.dueDate ? formatDate(currentLend.dueDate) : '-';
    document.getElementById('lendSource').textContent = currentLend.source;

    // Description
    if (currentLend.description) {
        document.getElementById('lendDescription').textContent = currentLend.description;
        document.getElementById('descriptionSection').style.display = 'block';
    }

    // Photo
    if (currentLend.photo) {
        document.getElementById('lendPhoto').src = currentLend.photo;
        document.getElementById('photoSection').style.display = 'block';
    }

    // Status badge
    const statusBadge = document.getElementById('statusBadge');
    if (currentLend.status === 'returned') {
        statusBadge.className = 'badge badge-success';
        statusBadge.textContent = 'Kembali';
        // Hide Return button if already returned
        document.getElementById('returnButtonContainer').style.display = 'none';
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

function editLend() {
    window.location.href = '{{ route("lends.edit", ":id") }}'.replace(':id', lendId);
}

function markAsReturned() {
    window.showConfirmation({
        title: 'Tandai sebagai Kembali',
        text: `Apakah piutang "${currentLend.name}" sudah dikembalikan?`,
        icon: 'question',
        confirmButtonText: 'Ya, Sudah Kembali',
        cancelButtonText: 'Batal'
    }, function() {
        // Update status in state
        const lendIndex = window.__state.lends.findIndex(l => l.id == lendId);
        if (lendIndex !== -1) {
            window.__state.lends[lendIndex].status = 'returned';
            window.__state.lends[lendIndex].returnedAt = new Date().toISOString();

            // Save to localStorage
            window.saveState();

            // Show success and reload
            window.showToast('Piutang berhasil ditandai kembali', 'success', 2000);

            setTimeout(() => {
                window.location.reload();
            }, 2000);
        }
    });
}

function deleteLend() {
    window.showConfirmation({
        title: 'Hapus Piutang',
        text: `Apakah Anda yakin ingin menghapus piutang "${currentLend.name}"? Aksi ini tidak dapat dibatalkan.`,
        icon: 'warning',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626'
    }, function() {
        // Remove from state
        const lendIndex = window.__state.lends.findIndex(l => l.id == lendId);
        if (lendIndex !== -1) {
            window.__state.lends.splice(lendIndex, 1);

            // Save to localStorage
            window.saveState();

            // Show success and redirect
            window.showToast('Piutang berhasil dihapus', 'success', 2000);

            setTimeout(() => {
                window.location.href = '{{ route("lends.index") }}';
            }, 2000);
        }
    });
}
</script>
@endpush
