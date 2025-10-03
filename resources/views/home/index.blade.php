@extends('layouts.main', ['title' => 'Dashboard - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <h1 class="text-2xl font-bold mb-sm">Dashboard</h1>
        <p class="text-muted text-sm">Selamat datang kembali!</p>
    </div>

    <!-- Carousel 4 Cards: Bank, Cash, Hutang, Di-hutangkan -->
    <div class="carousel-container mb-xl">
        <div class="carousel-wrapper">
            <!-- Card 1: Bank -->
            <div class="carousel-item">
                <x-card variant="hoverable">
                    <div class="flex items-center justify-between mb-md">
                        <div class="text-sm text-muted">Saldo Bank</div>
                        <i class="fas fa-university" style="color: var(--color-muted);"></i>
                    </div>
                    <div class="text-2xl font-bold mb-md" id="bankBalance">Rp 0</div>
                    <a href="#" class="text-sm" style="color: var(--color-muted);">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                </x-card>
            </div>

            <!-- Card 2: Cash -->
            <div class="carousel-item">
                <x-card variant="hoverable">
                    <div class="flex items-center justify-between mb-md">
                        <div class="text-sm text-muted">Saldo Cash</div>
                        <i class="fas fa-wallet" style="color: var(--color-muted);"></i>
                    </div>
                    <div class="text-2xl font-bold mb-md" id="cashBalance">Rp 0</div>
                    <a href="#" class="text-sm" style="color: var(--color-muted);">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                </x-card>
            </div>

            <!-- Card 3: Hutang -->
            <div class="carousel-item">
                <x-card variant="hoverable">
                    <div class="flex items-center justify-between mb-md">
                        <div class="text-sm text-muted">Hutang</div>
                        <i class="fas fa-hand-holding-usd" style="color: var(--color-muted);"></i>
                    </div>
                    <div class="text-2xl font-bold mb-md" id="debtBalance">Rp 0</div>
                    <a href="{{ route('debts.index') }}" class="text-sm" style="color: var(--color-muted);">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                </x-card>
            </div>

            <!-- Card 4: Di-hutangkan -->
            <div class="carousel-item">
                <x-card variant="hoverable">
                    <div class="flex items-center justify-between mb-md">
                        <div class="text-sm text-muted">Di-hutangkan</div>
                        <i class="fas fa-handshake" style="color: var(--color-muted);"></i>
                    </div>
                    <div class="text-2xl font-bold mb-md" id="lendBalance">Rp 0</div>
                    <a href="{{ route('lends.index') }}" class="text-sm" style="color: var(--color-muted);">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                </x-card>
            </div>
        </div>
    </div>

    <!-- Menu Grid 4 Icons -->
    <div class="grid-4 mb-xl">
        <a href="{{ route('categories.index') }}">
            <x-card variant="hoverable">
                <div class="text-center">
                    <i class="fas fa-tags text-2xl mb-sm" style="color: var(--color-muted);"></i>
                    <div class="text-sm">Kategori</div>
                </div>
            </x-card>
        </a>

        <a href="{{ route('debts.index') }}">
            <x-card variant="hoverable">
                <div class="text-center">
                    <i class="fas fa-hand-holding-usd text-2xl mb-sm" style="color: var(--color-muted);"></i>
                    <div class="text-sm">Hutang</div>
                </div>
            </x-card>
        </a>

        <a href="{{ route('lends.index') }}">
            <x-card variant="hoverable">
                <div class="text-center">
                    <i class="fas fa-handshake text-2xl mb-sm" style="color: var(--color-muted);"></i>
                    <div class="text-sm">Di-hutangkan</div>
                </div>
            </x-card>
        </a>

        <a href="{{ route('ai.index') }}">
            <x-card variant="hoverable">
                <div class="text-center">
                    <i class="fas fa-robot text-2xl mb-sm" style="color: var(--color-muted);"></i>
                    <div class="text-sm">AI Chat</div>
                </div>
            </x-card>
        </a>
    </div>

    <!-- Charts Section -->
    <div class="mb-lg">
        <h2 class="text-xl font-bold mb-md">Pengeluaran</h2>

        <!-- Chart 1: 7 Hari Terakhir -->
        <x-card class="mb-lg">
            <h3 class="text-lg font-semibold mb-md">7 Hari Terakhir</h3>
            <x-chart id="chart7Days" height="250" />
        </x-card>

        <!-- Chart 2: 12 Bulan Terakhir -->
        <x-card>
            <h3 class="text-lg font-semibold mb-md">12 Bulan Terakhir</h3>
            <x-chart id="chart12Months" height="250" />
        </x-card>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Display saved balances
    if (window.__state) {
        document.getElementById('bankBalance').textContent = window.formatRupiah(window.__state.bank);
        document.getElementById('cashBalance').textContent = window.formatRupiah(window.__state.cash);

        // Placeholder for debt and lend (will be populated from transactions later)
        document.getElementById('debtBalance').textContent = window.formatRupiah(0);
        document.getElementById('lendBalance').textContent = window.formatRupiah(0);
    }

    // Initialize Charts
    initCharts();
});

function initCharts() {
    // Chart 7 Days - Dummy data
    const ctx7Days = document.getElementById('chart7Days');
    if (ctx7Days) {
        new Chart(ctx7Days, {
            type: 'bar',
            data: {
                labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                datasets: [{
                    label: 'Pengeluaran',
                    data: [50000, 75000, 120000, 90000, 150000, 200000, 180000],
                    backgroundColor: 'rgba(255, 255, 255, 0.2)',
                    borderColor: 'rgba(255, 255, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#a3a3a3',
                            callback: function(value) {
                                return 'Rp ' + (value / 1000) + 'k';
                            }
                        },
                        grid: {
                            color: '#262626'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#a3a3a3'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Chart 12 Months - Dummy data
    const ctx12Months = document.getElementById('chart12Months');
    if (ctx12Months) {
        new Chart(ctx12Months, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Pengeluaran',
                    data: [1200000, 1500000, 1800000, 1400000, 2000000, 2200000, 1900000, 2100000, 2300000, 2500000, 2400000, 2600000],
                    backgroundColor: 'rgba(255, 255, 255, 0.1)',
                    borderColor: 'rgba(255, 255, 255, 1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#a3a3a3',
                            callback: function(value) {
                                return 'Rp ' + (value / 1000000) + 'jt';
                            }
                        },
                        grid: {
                            color: '#262626'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#a3a3a3'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
}
</script>
@endpush
