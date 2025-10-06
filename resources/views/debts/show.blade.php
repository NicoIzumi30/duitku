@extends('layouts.main', ['title' => 'Detail Hutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('debts.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Detail Hutang</h1>
        <p class="text-muted text-sm">Informasi lengkap hutang</p>
    </div>

    <!-- Detail Card -->
    <x-card class="mb-lg">
        <div class="mb-md">
            <h2 class="text-xl font-bold mb-sm">{{ $debt->name }}</h2>
            <x-badge :type="$debt->status" />
        </div>

        <div class="mb-lg">
            <div class="text-2xl font-bold" style="color: #ef4444;">Rp {{ number_format($debt->amount, 0, ',', '.') }}</div>
        </div>

        <div class="grid-2 mb-lg">
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Pemberi Pinjaman</div>
                <div>{{ $debt->creditor }}</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Tanggal Pinjam</div>
                <div>{{ \Carbon\Carbon::parse($debt->date)->format('d F Y') }}</div>
            </div>

            @if($debt->due_date)
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Jatuh Tempo</div>
                <div>{{ \Carbon\Carbon::parse($debt->due_date)->format('d F Y') }}</div>
            </div>
            @endif

            @if($debt->source)
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Dana Masuk</div>
                <div>{{ $debt->source }}</div>
            </div>
            @endif
        </div>

        @if($debt->notes)
        <div class="mb-lg">
            <div class="text-sm text-muted mb-xs">Catatan</div>
            <p>{{ $debt->notes }}</p>
        </div>
        @endif

        @if($debt->photo)
        <div>
            <div class="text-sm text-muted mb-xs">Foto Bukti</div>
            <img src="{{ $debt->photo }}" alt="Bukti" style="max-width: 100%; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        </div>
        @endif
    </x-card>

    <!-- Actions -->
    <div class="flex gap-md mb-md">
        <x-button variant="primary" onclick="window.location.href='{{ route('debts.edit', $debt) }}'">
            <i class="fas fa-edit"></i>
            Edit
        </x-button>

        @if($debt->status === 'ongoing')
        <form action="{{ route('debts.mark-as-paid', $debt) }}" method="POST" style="display: inline;">
            @csrf
            <x-button type="submit" variant="outline">
                <i class="fas fa-check-circle"></i>
                Lunas
            </x-button>
        </form>
        @endif

        <x-button variant="outline" onclick="confirmDelete()" style="border-color: var(--color-error); color: var(--color-error);">
            <i class="fas fa-trash"></i>
            Hapus
        </x-button>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteForm" action="{{ route('debts.destroy', $debt) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
function confirmDelete() {
    Swal.fire({
        title: 'Hapus Data?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm').submit();
        }
    });
}
</script>
@endpush
