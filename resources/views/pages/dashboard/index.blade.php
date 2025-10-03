@extends('layouts.app')

@section('title', 'Dashboard Beranda')

@section('page-title', 'Beranda')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Total Categories -->
    <div class="bg-[#171717] rounded-xl p-6 shadow-sm border border-gray-800 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-blue-600 rounded-xl">
                <i class="fas fa-folder text-white text-xl"></i>
            </div>
            <span class="text-2xl font-bold text-white">
                {{ $categoriesCount }}
            </span>
        </div>
        <h3 class="text-sm font-medium text-gray-400 mb-1">
            Jumlah Kategori
        </h3>
    </div>

    <!-- Total Products -->
    <div class="bg-[#171717] rounded-xl p-6 shadow-sm border border-gray-800 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-green-600 rounded-xl">
                <i class="fas fa-box text-white text-xl"></i>
            </div>
            <span class="text-2xl font-bold text-white">
                {{ $productsCount }}
            </span>
        </div>
        <h3 class="text-sm font-medium text-gray-400 mb-1">
            Jumlah Produk
        </h3>
    </div>

    <!-- Total Visitors -->
    <div class="bg-[#171717] rounded-xl p-6 shadow-sm border border-gray-800 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-purple-600 rounded-xl">
                <i class="fas fa-users text-white text-xl"></i>
            </div>
            <span class="text-2xl font-bold text-white">
                {{ $visitorsCount }}
            </span>
        </div>
        <h3 class="text-sm font-medium text-gray-400 mb-1">
            Jumlah Pengunjung
        </h3>
    </div>
</div>

<!-- Chart Section -->
<div class="bg-[#171717] rounded-xl p-6 shadow-sm border border-gray-800">
    <h3 class="text-lg font-semibold text-white mb-6">Statistik Pengunjung 12 Bulan Terakhir</h3>
    <canvas id="visitorChart" class="w-full" style="max-height: 400px;"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('visitorChart').getContext('2d');
    const visitorChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($monthlyData, 'month')) !!},
            datasets: [{
                label: 'Jumlah Pengunjung',
                data: {!! json_encode(array_column($monthlyData, 'count')) !!},
                backgroundColor: 'rgba(55, 65, 81, 0.8)',
                borderColor: 'rgba(55, 65, 81, 1)',
                borderWidth: 1,
                borderRadius: 5,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: '#9CA3AF'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Pengunjung: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: '#9CA3AF'
                    },
                    grid: {
                        color: 'rgba(75, 85, 99, 0.3)'
                    }
                },
                x: {
                    ticks: {
                        color: '#9CA3AF'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

@endsection
