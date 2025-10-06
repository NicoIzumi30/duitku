@extends('layouts.auth', ['title' => 'Onboarding - duit.ku'])

@section('content')
<div class="auth-container fade-in">
    <div class="auth-box slide-up">
        <x-card>
            <!-- Header -->
            <div class="text-center mb-xl">
                <h1 class="text-2xl font-bold mb-sm">Selamat Datang!</h1>
                <p class="text-muted text-sm">Atur saldo awal Anda untuk memulai</p>
            </div>

            <!-- Onboarding Form -->
            <form action="{{ route('onboarding.store') }}" method="POST">
                @csrf

                <x-field
                    label="Saldo Awal"
                    name="initial_balance"
                    help="Masukkan total saldo yang Anda miliki saat ini"
                >
                    <x-input
                        type="number"
                        name="initial_balance"
                        placeholder="0"
                        value="{{ old('initial_balance', 0) }}"
                        min="0"
                        step="1000"
                        required
                    />
                    @error('initial_balance')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field
                    label="Akun Utama"
                    name="main_account"
                    help="Pilih jenis akun utama untuk mengelola keuangan"
                >
                    <x-select name="main_account" required>
                        <option value="">Pilih Akun</option>
                        <option value="Bank" {{ old('main_account') === 'Bank' ? 'selected' : '' }}>Bank</option>
                        <option value="Cash" {{ old('main_account') === 'Cash' ? 'selected' : '' }}>Cash (Tunai)</option>
                    </x-select>
                    @error('main_account')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field
                    label="Estimasi Pemasukan Bulanan (Opsional)"
                    name="monthly_income"
                    help="Berapa estimasi pemasukan Anda per bulan?"
                >
                    <x-input
                        type="number"
                        name="monthly_income"
                        placeholder="0"
                        value="{{ old('monthly_income') }}"
                        min="0"
                        step="1000"
                    />
                    @error('monthly_income')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field
                    label="Estimasi Pengeluaran Bulanan (Opsional)"
                    name="monthly_expense"
                    help="Berapa estimasi pengeluaran Anda per bulan?"
                >
                    <x-input
                        type="number"
                        name="monthly_expense"
                        placeholder="0"
                        value="{{ old('monthly_expense') }}"
                        min="0"
                        step="1000"
                    />
                    @error('monthly_expense')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-check"></i>
                    Mulai Sekarang
                </x-button>
            </form>
        </x-card>
    </div>
</div>
@endsection
