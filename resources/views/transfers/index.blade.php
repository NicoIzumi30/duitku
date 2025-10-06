@extends('layouts.main', ['title' => 'Transfer - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <h1 class="text-2xl font-bold mb-sm">Transfer</h1>
        <p class="text-muted text-sm">Riwayat transfer antar akun Anda</p>
    </div>

    <!-- Toolbar - Responsive -->
    <div class="toolbar-responsive mb-lg">
        <div class="toolbar-left">
            <a href="{{ route('transfers.create') }}">
                <x-button variant="primary">
                    <i class="fas fa-exchange-alt"></i>
                    Buat Transfer
                </x-button>
            </a>
        </div>
    </div>

    <!-- Transfers List -->
    <div id="transfersList">
        @if($transfers->isEmpty())
            <x-card>
                <p class="text-center text-muted">Belum ada riwayat transfer</p>
            </x-card>
        @else
            <!-- Desktop: Table -->
            <div class="table-view">
                <x-card>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Dari</th>
                                    <th>Ke</th>
                                    <th>Jumlah</th>
                                    <th>Biaya Admin</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transfers as $index => $transfer)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($transfer->date)->format('d M Y') }}</td>
                                        <td>{{ $transfer->fromAccount->name }}</td>
                                        <td>{{ $transfer->toAccount->name }}</td>
                                        <td>{{ 'Rp ' . number_format($transfer->amount, 0, ',', '.') }}</td>
                                        <td>{{ 'Rp ' . number_format($transfer->admin_fee, 0, ',', '.') }}</td>
                                        <td class="font-bold">{{ 'Rp ' . number_format($transfer->amount + $transfer->admin_fee, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('transfers.show', $transfer) }}">
                                                <x-button variant="ghost" size="sm">
                                                    <i class="fas fa-eye"></i>
                                                </x-button>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            </div>

            <!-- Mobile: Card List -->
            <div class="card-list-view">
                @foreach($transfers as $transfer)
                    <x-card variant="hoverable" class="mb-md" onclick="window.location.href='{{ route('transfers.show', $transfer) }}'" style="cursor: pointer;">
                        <div class="flex justify-between items-start mb-sm">
                            <div class="flex-1">
                                <div class="flex items-center gap-sm mb-xs">
                                    <i class="fas fa-arrow-right" style="color: var(--color-muted);"></i>
                                    <span class="text-sm text-muted">{{ \Carbon\Carbon::parse($transfer->date)->format('d M Y') }}</span>
                                </div>
                                <div class="mb-xs">
                                    <div class="text-sm text-muted">Dari: <span class="font-semibold text-white">{{ $transfer->fromAccount->name }}</span></div>
                                    <div class="text-sm text-muted">Ke: <span class="font-semibold text-white">{{ $transfer->toAccount->name }}</span></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-lg">{{ 'Rp ' . number_format($transfer->amount, 0, ',', '.') }}</div>
                                @if($transfer->admin_fee > 0)
                                    <div class="text-xs text-muted">+ Biaya Rp {{ number_format($transfer->admin_fee, 0, ',', '.') }}</div>
                                @endif
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
