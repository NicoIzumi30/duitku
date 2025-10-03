@extends('layouts.main', ['title' => 'Pengeluaran - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <h1 class="text-2xl font-bold mb-sm">Pengeluaran</h1>
        <p class="text-muted text-sm">Kelola pengeluaran Anda</p>
    </div>

    <!-- Toolbar - Responsive -->
    <div class="toolbar-responsive mb-lg">
        <div class="toolbar-left">
            <a href="{{ route('expense.create') }}">
                <x-button variant="primary">
                    <i class="fas fa-plus"></i>
                    Tambah Pengeluaran
                </x-button>
            </a>
        </div>

        <div class="toolbar-right">
            <x-input
                type="search"
                name="search"
                placeholder="Cari pengeluaran..."
                id="searchInput"
                onkeyup="searchTransactions()"
            />
        </div>
    </div>

    <!-- Filter Chips -->
    <div class="filter-chips mb-lg">
        <button class="filter-chip active" data-filter="7d" onclick="filterByPeriod('7d', this)">7 Hari</button>
        <button class="filter-chip" data-filter="30d" onclick="filterByPeriod('30d', this)">30 Hari</button>
        <button class="filter-chip" data-filter="12m" onclick="filterByPeriod('12m', this)">12 Bulan</button>
    </div>

    <!-- Table Desktop / Card List Mobile -->
    <div id="expenseList">
        <!-- Will be populated by JS -->
        <x-card>
            <p class="text-center text-muted">Memuat data...</p>
        </x-card>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentFilter = '7d';
let expenseData = [];

document.addEventListener('DOMContentLoaded', function() {
    loadExpenseData();
    renderTable();
});

function loadExpenseData() {
    // Load from state
    if (window.__state && window.__state.transactions) {
        expenseData = window.__state.transactions.filter(t => t.type === 'expense');
    } else {
        expenseData = [];
    }
}

function renderTable() {
    const container = document.getElementById('expenseList');
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();

    // Filter by search
    let filtered = expenseData.filter(item => {
        return item.name.toLowerCase().includes(searchTerm) ||
               item.category.toLowerCase().includes(searchTerm);
    });

    // Filter by period
    filtered = filterByDatePeriod(filtered, currentFilter);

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
                            <th>Nama</th>
                            <th>Nominal</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${filtered.map((item, index) => `
                            <tr onclick="window.location.href='{{ route("expense.show", ":id") }}'.replace(':id', ${item.id})" style="cursor: pointer;">
                                <td>${index + 1}</td>
                                <td>${item.name}</td>
                                <td>${window.formatRupiah(item.amount)}</td>
                                <td>${item.category}</td>
                                <td>${formatDate(item.date)}</td>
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
                <div class="card card-hoverable mb-md" onclick="window.location.href='{{ route("expense.show", ":id") }}'.replace(':id', ${item.id})" style="cursor: pointer;">
                    <div class="flex justify-between items-center mb-sm">
                        <div class="font-semibold">${item.name}</div>
                        <div class="text-lg font-bold" style="color: var(--color-error);">${window.formatRupiah(item.amount)}</div>
                    </div>
                    <div class="flex justify-between text-sm text-muted">
                        <span>${item.category}</span>
                        <span>${formatDate(item.date)}</span>
                    </div>
                </div>
            `).join('')}
        </div>
    `;

    container.innerHTML = tableHTML + cardListHTML;
}

function filterByPeriod(period, button) {
    currentFilter = period;

    // Update active chip
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.classList.remove('active');
    });
    button.classList.add('active');

    renderTable();
}

function filterByDatePeriod(data, period) {
    const now = new Date();
    const filtered = data.filter(item => {
        const itemDate = new Date(item.date);
        const diffTime = Math.abs(now - itemDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (period === '7d') return diffDays <= 7;
        if (period === '30d') return diffDays <= 30;
        if (period === '12m') return diffDays <= 365;

        return true;
    });

    return filtered;
}

function searchTransactions() {
    renderTable();
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    const options = { day: 'numeric', month: 'short', year: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}
</script>
@endpush
