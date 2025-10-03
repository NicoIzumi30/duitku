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
            <form id="onboardingForm">
                <x-field
                    label="Saldo Bank"
                    name="bank_balance"
                    help="Masukkan total saldo di rekening bank Anda"
                >
                    <x-input
                        type="number"
                        name="bank_balance"
                        placeholder="0"
                        min="0"
                        step="1000"
                        required
                    />
                </x-field>

                <x-field
                    label="Saldo Cash (Tunai)"
                    name="cash_balance"
                    help="Masukkan total uang tunai yang Anda miliki"
                >
                    <x-input
                        type="number"
                        name="cash_balance"
                        placeholder="0"
                        min="0"
                        step="1000"
                        required
                    />
                </x-field>

                <div class="card mb-md" style="background: var(--color-bg); padding: var(--space-md);">
                    <div class="flex justify-between items-center mb-sm">
                        <span class="text-sm text-muted">Total Saldo Awal</span>
                    </div>
                    <div class="text-xl font-bold" id="totalBalance">Rp 0</div>
                </div>

                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-check"></i>
                    Mulai Sekarang
                </x-button>
            </form>
        </x-card>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const onboardingForm = document.getElementById('onboardingForm');
    const bankInput = document.querySelector('[name="bank_balance"]');
    const cashInput = document.querySelector('[name="cash_balance"]');
    const totalBalanceEl = document.getElementById('totalBalance');

    // Format rupiah
    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    // Update total balance
    function updateTotal() {
        const bank = parseFloat(bankInput.value) || 0;
        const cash = parseFloat(cashInput.value) || 0;
        const total = bank + cash;

        totalBalanceEl.textContent = formatRupiah(total);
    }

    // Listen to input changes
    bankInput.addEventListener('input', updateTotal);
    cashInput.addEventListener('input', updateTotal);

    // Handle form submit
    onboardingForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const bank = parseFloat(bankInput.value) || 0;
        const cash = parseFloat(cashInput.value) || 0;

        // Initialize state
        if (!window.__state) {
            window.__state = {};
        }

        // Save to state
        window.__state.bank = bank;
        window.__state.cash = cash;
        window.__state.hasOnboarded = true;

        // Save to localStorage for persistence
        localStorage.setItem('duitku_state', JSON.stringify(window.__state));

        // Show success notification
        if (typeof Notify !== 'undefined') {
            new Notify({
                status: 'success',
                title: 'Berhasil',
                text: 'Saldo awal berhasil disimpan',
                effect: 'fade',
                speed: 300,
                autoclose: true,
                autotimeout: 2000
            });
        }

        // Redirect to home after short delay
        setTimeout(() => {
            window.location.href = '{{ route("home") }}';
        }, 1000);
    });
});
</script>
@endpush
