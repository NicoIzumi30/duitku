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
                    <div class="text-2xl font-bold mb-md">Rp {{ number_format($bank_balance, 0, ',', '.') }}</div>
                    <a href="{{ route('income.index') }}" class="text-sm" style="color: var(--color-muted);">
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
                    <div class="text-2xl font-bold mb-md">Rp {{ number_format($cash_balance, 0, ',', '.') }}</div>
                    <a href="{{ route('expense.index') }}" class="text-sm" style="color: var(--color-muted);">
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
                    <div class="text-2xl font-bold mb-md">Rp {{ number_format($total_debts, 0, ',', '.') }}</div>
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
                    <div class="text-2xl font-bold mb-md">Rp {{ number_format($total_lends, 0, ',', '.') }}</div>
                    <a href="{{ route('lends.index') }}" class="text-sm" style="color: var(--color-muted);">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                </x-card>
            </div>
        </div>
    </div>

    <!-- Menu Grid - Menu yang tidak di bottom nav -->
    <div class="grid-5 mb-xl">
        <a href="{{ route('income.index') }}">
            <x-card variant="hoverable">
                <div class="text-center">
                    <i class="fas fa-arrow-down text-2xl mb-sm" style="color: var(--color-muted);"></i>
                    <div class="text-sm">Pemasukan</div>
                </div>
            </x-card>
        </a>

        <a href="{{ route('expense.index') }}">
            <x-card variant="hoverable">
                <div class="text-center">
                    <i class="fas fa-arrow-up text-2xl mb-sm" style="color: var(--color-muted);"></i>
                    <div class="text-sm">Pengeluaran</div>
                </div>
            </x-card>
        </a>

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
                    <div class="text-sm">Piutang</div>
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
    initCharts();
});

function initCharts() {
    // Chart 7 Days - Backend data
    const ctx7Days = document.getElementById('chart7Days');
    if (ctx7Days) {
        const data7Days = @json($expense_7_days);
        new Chart(ctx7Days, {
            type: 'bar',
            data: {
                labels: data7Days.map(item => item.label),
                datasets: [{
                    label: 'Pengeluaran',
                    data: data7Days.map(item => item.value),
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

    // Chart 12 Months - Backend data
    const ctx12Months = document.getElementById('chart12Months');
    if (ctx12Months) {
        const data12Months = @json($expense_12_months);
        new Chart(ctx12Months, {
            type: 'line',
            data: {
                labels: data12Months.map(item => item.label),
                datasets: [{
                    label: 'Pengeluaran',
                    data: data12Months.map(item => item.value),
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
