@extends('layouts.main', ['title' => 'Akun - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <h1 class="text-2xl font-bold mb-sm">Akun</h1>
        <p class="text-muted text-sm">Kelola akun bank, cash, dan e-wallet Anda</p>
    </div>

    <!-- Summary Card -->
    <x-card class="mb-lg">
        <div class="text-center">
            <p class="text-sm text-muted mb-xs">Total Saldo</p>
            <h2 class="text-3xl font-bold">{{ 'Rp ' . number_format($totalBalance, 0, ',', '.') }}</h2>
        </div>
    </x-card>

    <!-- Toolbar - Responsive -->
    <div class="toolbar-responsive mb-lg">
        <div class="toolbar-left">
            <a href="{{ route('accounts.create') }}">
                <x-button variant="primary">
                    <i class="fas fa-plus"></i>
                    Tambah Akun
                </x-button>
            </a>
        </div>

        <div class="toolbar-right">
            <x-input
                type="search"
                name="search"
                placeholder="Cari akun..."
                id="searchInput"
                onkeyup="searchAccounts()"
            />
        </div>
    </div>

    <!-- Accounts List -->
    <div id="accountsList">
        @if($accounts->isEmpty())
            <x-card>
                <p class="text-center text-muted">Belum ada akun. Tambahkan akun pertama Anda!</p>
            </x-card>
        @else
            <div class="grid gap-md">
                @foreach($accounts as $account)
                    <x-card variant="hoverable" style="margin-bottom: 20px;">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-sm mb-xs">
                                    <h3 class="font-semibold text-lg">{{ $account->name }}</h3>
                                    <x-badge variant="{{ $account->is_active ? 'success' : 'muted' }}">
                                        {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </div>

                                <div class="flex items-center gap-sm mb-sm">
                                    <x-badge variant="primary" style="margin-top: 10px;">
                                        @if($account->type === 'bank')
                                            <i class="fas fa-university"></i> Bank
                                        @elseif($account->type === 'cash')
                                            <i class="fas fa-money-bill-wave"></i> Cash
                                        @else
                                            <i class="fas fa-wallet"></i> E-Wallet
                                        @endif
                                    </x-badge>
                                    @if($account->account_number)
                                        <span class="text-sm text-muted">{{ $account->account_number }}</span>
                                    @endif
                                </div>

                                <p class="text-2xl font-bold" style="color: {{ $account->balance >= 0 ? 'var(--color-success)' : 'var(--color-danger)' }}">
                                    {{ 'Rp ' . number_format($account->balance, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex gap-sm">
                                <a href="{{ route('accounts.edit', $account) }}">
                                    <x-button variant="ghost" size="sm">
                                        <i class="fas fa-edit"></i>
                                    </x-button>
                                </a>

                                @if($account->is_active)
                                    <form action="{{ route('accounts.destroy', $account) }}" method="POST" onsubmit="return confirm('Yakin ingin menonaktifkan akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="ghost" size="sm">
                                            <i class="fas fa-ban"></i>
                                        </x-button>
                                    </form>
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

@push('scripts')
<script>
const accountsData = @json($accounts);

function searchAccounts() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const container = document.getElementById('accountsList');

    const filtered = accountsData.filter(account => {
        const name = account.name || '';
        const accountNumber = account.account_number || '';
        const type = account.type || '';

        return name.toLowerCase().includes(searchTerm) ||
               accountNumber.toLowerCase().includes(searchTerm) ||
               type.toLowerCase().includes(searchTerm);
    });

    if (filtered.length === 0) {
        container.innerHTML = `
            <div class="card">
                <p class="text-center text-muted">Tidak ada akun yang ditemukan</p>
            </div>
        `;
        return;
    }

    let html = '<div class="grid gap-md">';

    filtered.forEach(account => {
        const statusBadge = account.is_active ?
            '<span class="badge badge-success">Aktif</span>' :
            '<span class="badge badge-muted">Nonaktif</span>';

        let typeIcon = '';
        let typeLabel = '';
        if (account.type === 'bank') {
            typeIcon = '<i class="fas fa-university"></i>';
            typeLabel = 'Bank';
        } else if (account.type === 'cash') {
            typeIcon = '<i class="fas fa-money-bill-wave"></i>';
            typeLabel = 'Cash';
        } else {
            typeIcon = '<i class="fas fa-wallet"></i>';
            typeLabel = 'E-Wallet';
        }

        const accountNumber = account.account_number ?
            `<span class="text-sm text-muted">${account.account_number}</span>` : '';

        const balanceColor = account.balance >= 0 ? 'var(--color-success)' : 'var(--color-danger)';

        const deleteButton = account.is_active ? `
            <form action="/accounts/${account.id}" method="POST" onsubmit="return confirm('Yakin ingin menonaktifkan akun ini?')" style="display: inline;">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-ghost btn-sm">
                    <i class="fas fa-ban"></i>
                </button>
            </form>
        ` : '';

        html += `
            <div class="card card-hoverable">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center gap-sm mb-xs">
                            <h3 class="font-semibold text-lg">${account.name}</h3>
                            ${statusBadge}
                        </div>

                        <div class="flex items-center gap-sm mb-sm">
                            <span class="badge badge-primary">
                                ${typeIcon} ${typeLabel}
                            </span>
                            ${accountNumber}
                        </div>

                        <p class="text-2xl font-bold" style="color: ${balanceColor}">
                            Rp ${new Intl.NumberFormat('id-ID').format(account.balance)}
                        </p>
                    </div>

                    <div class="flex gap-sm">
                        <a href="/accounts/${account.id}/edit">
                            <button class="btn btn-ghost btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                        </a>
                        ${deleteButton}
                    </div>
                </div>
            </div>
        `;
    });

    html += '</div>';
    container.innerHTML = html;
}
</script>
@endpush
