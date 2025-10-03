@extends('layouts.main', ['title' => 'Kategori - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <h1 class="text-2xl font-bold mb-sm">Kategori</h1>
        <p class="text-muted text-sm">Kelola kategori pemasukan dan pengeluaran</p>
    </div>

    <!-- Toolbar - Responsive -->
    <div class="toolbar-responsive mb-lg">
        <div class="toolbar-left">
            <a href="{{ route('categories.create') }}">
                <x-button variant="primary">
                    <i class="fas fa-plus"></i>
                    Tambah Kategori
                </x-button>
            </a>
        </div>

        <div class="toolbar-right">
            <x-input
                type="search"
                name="search"
                placeholder="Cari kategori..."
                id="searchInput"
                onkeyup="searchCategories()"
            />
        </div>
    </div>

    <!-- Filter Chips -->
    <div class="filter-chips mb-lg">
        <button class="filter-chip active" data-filter="all" onclick="filterByType('all', this)">Semua</button>
        <button class="filter-chip" data-filter="income" onclick="filterByType('income', this)">Pemasukan</button>
        <button class="filter-chip" data-filter="expense" onclick="filterByType('expense', this)">Pengeluaran</button>
    </div>

    <!-- Table Desktop / Card List Mobile -->
    <div id="categoryList">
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
let categoryData = [];

document.addEventListener('DOMContentLoaded', function() {
    loadCategoryData();
    renderTable();
});

function loadCategoryData() {
    // Load from state
    if (window.__state && window.__state.categories) {
        categoryData = window.__state.categories;
    } else {
        categoryData = [];
    }
}

function renderTable() {
    const container = document.getElementById('categoryList');
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();

    // Filter by search
    let filtered = categoryData.filter(item => {
        return item.name.toLowerCase().includes(searchTerm);
    });

    // Filter by type
    if (currentFilter !== 'all') {
        filtered = filtered.filter(item => item.type === currentFilter);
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
                            <th>Nama Kategori</th>
                            <th>Tipe</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${filtered.map((item, index) => `
                            <tr onclick="window.location.href='{{ route("categories.edit", ":id") }}'.replace(':id', ${item.id})" style="cursor: pointer;">
                                <td>${index + 1}</td>
                                <td>${item.name}</td>
                                <td>
                                    <span class="badge badge-${item.type === 'income' ? 'success' : 'error'}">
                                        ${item.type === 'income' ? 'Pemasukan' : 'Pengeluaran'}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-${item.active ? 'success' : 'muted'}">
                                        ${item.active ? 'Aktif' : 'Nonaktif'}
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
                <div class="card card-hoverable mb-md" onclick="window.location.href='{{ route("categories.edit", ":id") }}'.replace(':id', ${item.id})" style="cursor: pointer;">
                    <div class="flex justify-between items-center mb-sm">
                        <div class="font-semibold">${item.name}</div>
                        <span class="badge badge-${item.type === 'income' ? 'success' : 'error'}">
                            ${item.type === 'income' ? 'Pemasukan' : 'Pengeluaran'}
                        </span>
                    </div>
                    <div class="flex justify-between text-sm text-muted">
                        <span class="badge badge-${item.active ? 'success' : 'muted'}">
                            ${item.active ? 'Aktif' : 'Nonaktif'}
                        </span>
                    </div>
                </div>
            `).join('')}
        </div>
    `;

    container.innerHTML = tableHTML + cardListHTML;
}

function filterByType(type, button) {
    currentFilter = type;

    // Update active chip
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.classList.remove('active');
    });
    button.classList.add('active');

    renderTable();
}

function searchCategories() {
    renderTable();
}
</script>
@endpush
