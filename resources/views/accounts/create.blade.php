@extends('layouts.main', ['title' => 'Tambah Akun - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('accounts.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Tambah Akun</h1>
        <p class="text-muted text-sm">Buat akun baru untuk mengelola keuangan Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form action="{{ route('accounts.store') }}" method="POST" id="accountForm">
            @csrf

            <x-field label="Nama Akun" name="name">
                <x-input
                    type="text"
                    name="name"
                    placeholder="Contoh: Bank BCA, Cash, GoPay"
                    value="{{ old('name') }}"
                    required
                />
                @error('name')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Tipe Akun" name="type">
                <x-select name="type" required>
                    <option value="">Pilih Tipe</option>
                    <option value="bank" {{ old('type') === 'bank' ? 'selected' : '' }}>Bank</option>
                    <option value="cash" {{ old('type') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="e-wallet" {{ old('type') === 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
                </x-select>
                @error('type')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Saldo Awal" name="balance">
                <x-input
                    type="number"
                    name="balance"
                    placeholder="0"
                    value="{{ old('balance', 0) }}"
                    min="0"
                    step="1000"
                    required
                />
                @error('balance')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Status" name="is_active">
                <div class="flex items-center gap-sm">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="w-4 h-4"
                    />
                    <label for="is_active" class="text-sm">Aktifkan akun</label>
                </div>
                @error('is_active')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-save"></i>
                    Simpan
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('accounts.index') }}'">
                    Batal
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
