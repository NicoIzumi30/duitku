@extends('layouts.main', ['title' => 'Detail Transfer - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('transfers.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Detail Transfer</h1>
        <p class="text-muted text-sm">Informasi lengkap transfer</p>
    </div>

    <!-- Detail Card -->
    <x-card class="mb-lg">
        <div class="mb-md">
            <h2 class="text-lg font-bold mb-xs">Informasi Transfer</h2>
            <p class="text-sm text-muted">{{ \Carbon\Carbon::parse($transfer->date)->format('d F Y, H:i') }}</p>
        </div>

        <!-- Transfer Flow -->
        <div class="mb-lg">
            <x-card style="background: #171717;">
                <div class="flex items-center justify-between gap-md">
                    <!-- From Account -->
                    <div class="flex-1 text-center">
                        <div class="text-sm text-muted mb-xs">Dari</div>
                        <div class="font-semibold mb-xs">{{ $transfer->fromAccount->name }}</div>
                        @if($transfer->fromAccount->type === 'bank')
                            <span class="text-xs" style="background: #3b82f6; color: white; padding: 2px 8px; border-radius: 4px;">
                                <i class="fas fa-university"></i> Bank
                            </span>
                        @elseif($transfer->fromAccount->type === 'cash')
                            <span class="text-xs" style="background: #10b981; color: white; padding: 2px 8px; border-radius: 4px;">
                                <i class="fas fa-money-bill-wave"></i> Cash
                            </span>
                        @else
                            <span class="text-xs" style="background: #8b5cf6; color: white; padding: 2px 8px; border-radius: 4px;">
                                <i class="fas fa-wallet"></i> E-Wallet
                            </span>
                        @endif
                    </div>

                    <!-- Arrow -->
                    <div class="flex-shrink-0">
                        <i class="fas fa-arrow-right text-2xl" style="color: var(--color-muted);"></i>
                    </div>

                    <!-- To Account -->
                    <div class="flex-1 text-center">
                        <div class="text-sm text-muted mb-xs">Ke</div>
                        <div class="font-semibold mb-xs">{{ $transfer->toAccount->name }}</div>
                        @if($transfer->toAccount->type === 'bank')
                            <span class="text-xs" style="background: #3b82f6; color: white; padding: 2px 8px; border-radius: 4px;">
                                <i class="fas fa-university"></i> Bank
                            </span>
                        @elseif($transfer->toAccount->type === 'cash')
                            <span class="text-xs" style="background: #10b981; color: white; padding: 2px 8px; border-radius: 4px;">
                                <i class="fas fa-money-bill-wave"></i> Cash
                            </span>
                        @else
                            <span class="text-xs" style="background: #8b5cf6; color: white; padding: 2px 8px; border-radius: 4px;">
                                <i class="fas fa-wallet"></i> E-Wallet
                            </span>
                        @endif
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Amount Details -->
        <div class="mb-lg">
            <div class="grid gap-md">
                <div class="flex justify-between items-center p-md" style="background: #171717; border-radius: 8px;">
                    <span class="text-sm text-muted">Jumlah Transfer</span>
                    <span class="font-bold text-lg">Rp {{ number_format($transfer->amount, 0, ',', '.') }}</span>
                </div>

                @if($transfer->admin_fee > 0)
                <div class="flex justify-between items-center p-md" style="background: #171717; border-radius: 8px;">
                    <span class="text-sm text-muted">Biaya Admin</span>
                    <span class="font-semibold">Rp {{ number_format($transfer->admin_fee, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="flex justify-between items-center p-md" style="background: #262626; border-radius: 8px; border: 1px solid var(--color-border);">
                    <span class="font-semibold">Total Didebet</span>
                    <span class="font-bold text-xl" style="color: #ef4444;">Rp {{ number_format($transfer->amount + $transfer->admin_fee, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        @if($transfer->notes)
        <div>
            <div class="text-sm text-muted mb-xs">Catatan</div>
            <p>{{ $transfer->notes }}</p>
        </div>
        @endif
    </x-card>

    <!-- Actions -->
    <div class="flex gap-md">
        <x-button variant="outline" onclick="window.location.href='{{ route('transfers.index') }}'">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar
        </x-button>
    </div>
</div>
@endsection
