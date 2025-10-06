@extends('layouts.main', ['title' => 'Buat Transfer - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('transfers.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Buat Transfer</h1>
        <p class="text-muted text-sm">Transfer dana antar akun Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form action="{{ route('transfers.store') }}" method="POST" id="transferForm">
            @csrf

            <x-field label="Dari Akun" name="from_account_id">
                <x-select name="from_account_id" id="from_account_id" required onchange="updateAccountInfo()">
                    <option value="">Pilih Akun Sumber</option>
                    @foreach($accounts as $account)
                        <option
                            value="{{ $account->id }}"
                            data-balance="{{ $account->balance }}"
                            {{ old('from_account_id') == $account->id ? 'selected' : '' }}
                        >
                            {{ $account->name }} - Rp {{ number_format($account->balance, 0, ',', '.') }}
                        </option>
                    @endforeach
                </x-select>
                <p class="text-xs text-muted mt-xs" id="fromAccountBalance"></p>
                @error('from_account_id')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Ke Akun" name="to_account_id">
                <x-select name="to_account_id" id="to_account_id" required>
                    <option value="">Pilih Akun Tujuan</option>
                    @foreach($accounts as $account)
                        <option
                            value="{{ $account->id }}"
                            {{ old('to_account_id') == $account->id ? 'selected' : '' }}
                        >
                            {{ $account->name }}
                        </option>
                    @endforeach
                </x-select>
                @error('to_account_id')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Jumlah Transfer" name="amount">
                <x-input
                    type="number"
                    name="amount"
                    id="amount"
                    placeholder="0"
                    value="{{ old('amount') }}"
                    min="1"
                    step="1000"
                    required
                    onkeyup="calculateTotal()"
                />
                @error('amount')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Biaya Admin (Opsional)" name="admin_fee">
                <x-input
                    type="number"
                    name="admin_fee"
                    id="admin_fee"
                    placeholder="0"
                    value="{{ old('admin_fee', 0) }}"
                    min="0"
                    step="100"
                    onkeyup="calculateTotal()"
                />
                @error('admin_fee')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <!-- Total Display -->
            <x-card class="mb-md" style="background: #171717;">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-muted">Total yang akan didebet dari akun sumber:</span>
                    <span class="font-bold text-lg" id="totalAmount">Rp 0</span>
                </div>
            </x-card>

            <x-field label="Tanggal Transfer" name="date">
                <x-input
                    type="date"
                    name="date"
                    value="{{ old('date', date('Y-m-d')) }}"
                    required
                />
                @error('date')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Catatan (Opsional)" name="notes">
                <x-textarea
                    name="notes"
                    placeholder="Tambahkan catatan transfer..."
                >{{ old('notes') }}</x-textarea>
                @error('notes')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-exchange-alt"></i>
                    Transfer
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('transfers.index') }}'">
                    Batal
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection

@push('scripts')
<script>
function calculateTotal() {
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const adminFee = parseFloat(document.getElementById('admin_fee').value) || 0;
    const total = amount + adminFee;

    document.getElementById('totalAmount').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
}

function updateAccountInfo() {
    const fromAccountSelect = document.getElementById('from_account_id');
    const selectedOption = fromAccountSelect.options[fromAccountSelect.selectedIndex];
    const balance = selectedOption.getAttribute('data-balance');

    if (balance) {
        document.getElementById('fromAccountBalance').textContent =
            'Saldo tersedia: Rp ' + new Intl.NumberFormat('id-ID').format(balance);
    } else {
        document.getElementById('fromAccountBalance').textContent = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateTotal();
    updateAccountInfo();
});
</script>
@endpush
