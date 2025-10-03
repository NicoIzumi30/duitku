@extends('layouts.main', ['title' => 'Dihutangkan - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <h1 class="text-2xl font-bold mb-sm">Dihutangkan</h1>
        <p class="text-muted text-sm">Kelola catatan piutang Anda</p>
    </div>

    <!-- Toolbar - Responsive -->
    <div class="toolbar-responsive mb-lg">
        <div class="toolbar-left">
            <a href="{{ route('lends.create') }}">
                <x-button variant="primary">
                    <i class="fas fa-plus"></i>
                    Tambah Piutang
                </x-button>
            </a>
        </div>

        <div class="toolbar-right">
            <x-input
                type="search"
                name="search"
                placeholder="Cari piutang..."
                id="searchInput"
                onkeyup="searchLends()"
            />
        </div>
    </div>

    <!-- Filter Chips -->
    <div class="filter-chips mb-lg">
        <button class="filter-chip active" data-filter="all" onclick="filterByStatus('all', this)">Semua</button>
        <button class="filter-chip" data-filter="ongoing" onclick="filterByStatus('ongoing', this)">Berlangsung</button>
        <button class="filter-chip" data-filter="returned" onclick="filterByStatus('returned', this)">Kembali</button>
    </div>

    <!-- Table Desktop / Card List Mobile -->
    <div id="lendList">
        <!-- Will be populated by JS -->
        <x-card>
            <p class="text-center text-muted">Memuat data...</p>
        </x-card>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentFilter = 'all';
let lendData = [];

document.addEventListener('DOMContentLoaded', function() {
    loadLendData();
    renderTable();
});

function loadLendData() {
    // Load from state
    if (window.__state && window.__state.lends) {
        lendData = window.__state.lends;
    } else {
        lendData = [];
    }
}

function renderTable() {
    const container = document.getElementById('lendList');
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();

    // Filter by search
    let filtered = lendData.filter(item => {
        return item.name.toLowerCase().includes(searchTerm) ||
               item.borrower.toLowerCase().includes(searchTerm);
    });

    // Filter by status
    if (currentFilter !== 'all') {
        filtered = filtered.filter(item => item.status === currentFilter);
    }

    if (filtered.length === 0) {
        container.innerHTML = `
            <div class="card">
                <p class="text-center text-muted">Tidak ada data</p>
            </div>
        `;
        return;
    }

    // Desktop: Table
    const tableHTML = `
        <div class="card table-view">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Piutang</th>
                            <th>Peminjam</th>
                            <th>Nominal</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${filtered.map((item, index) => `
                            <tr onclick="window.location.href='{{ route("lends.show", ":id") }}'.replace(':id', ${item.id})" style="cursor: pointer;">
                                <td>${index + 1}</td>
                                <td>${item.name}</td>
                                <td>${item.borrower}</td>
                                <td style="color: var(--color-success);">${window.formatRupiah(item.amount)}</td>
                                <td>${item.dueDate ? window.dayjs(item.dueDate).format('DD MMM YYYY') : '-'}</td>
                                <td>
                                    <span class="badge badge-${item.status === 'returned' ? 'success' : 'ongoing'}">
                                        ${item.status === 'returned' ? 'Kembali' : 'Berlangsung'}
                                    </span>
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        </div>
    `;

    // Mobile: Card List
    const cardListHTML = `
        <div class="card-list-view">
            ${filtered.map(item => `
                <div class="card card-hoverable mb-md" onclick="window.location.href='{{ route("lends.show", ":id") }}'.replace(':id', ${item.id})" style="cursor: pointer;">
                    <div class="flex justify-between items-center mb-sm">
                        <div class="font-semibold">${item.name}</div>
                        <span class="badge badge-${item.status === 'returned' ? 'success' : 'ongoing'}">
                            ${item.status === 'returned' ? 'Kembali' : 'Berlangsung'}
                        </span>
                    </div>
                    <div class="text-sm text-muted mb-xs">
                        <i class="fas fa-user"></i> ${item.borrower}
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span style="color: var(--color-success); font-weight: 600;">${window.formatRupiah(item.amount)}</span>
                        <span class="text-muted">
                            <i class="fas fa-calendar"></i> ${item.dueDate ? window.dayjs(item.dueDate).format('DD MMM YYYY') : '-'}
                        </span>
                    </div>
                </div>
            `).join('')}
        </div>
    `;

    container.innerHTML = tableHTML + cardListHTML;
}

function filterByStatus(status, button) {
    currentFilter = status;

    // Update active chip
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.classList.remove('active');
    });
    button.classList.add('active');

    renderTable();
}

function searchLends() {
    renderTable();
}
</script>
@endpush
