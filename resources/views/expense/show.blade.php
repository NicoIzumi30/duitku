@extends('layouts.main', ['title' => 'Detail Pengeluaran - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('expense.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Detail Pengeluaran</h1>
        <p class="text-muted text-sm">Informasi lengkap pengeluaran</p>
    </div>

    <!-- Detail Card -->
    <x-card class="mb-lg">
        <div class="mb-lg">
            <h2 class="text-xl font-bold mb-sm">{{ $expense->title }}</h2>
            <div class="text-2xl font-bold" style="color: var(--color-error);">Rp {{ number_format($expense->amount, 0, ',', '.') }}</div>
        </div>

        <div class="grid-2 mb-lg">
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Tanggal</div>
                <div>{{ \Carbon\Carbon::parse($expense->date)->format('d F Y') }}</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Akun</div>
                <div>{{ $expense->account ? $expense->account->name : 'N/A' }}</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Kategori</div>
                <div>{{ $expense->category ? $expense->category->name : '-' }}</div>
            </div>
        </div>

        @if($expense->notes)
        <div class="mb-lg">
            <div class="text-sm text-muted mb-xs">Catatan</div>
            <p>{{ $expense->notes }}</p>
        </div>
        @endif

        @if($expense->photo)
        <div>
            <div class="text-sm text-muted mb-xs">Foto Bukti</div>
            <img src="{{ $expense->photo }}" alt="Bukti" style="max-width: 100%; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        </div>
        @endif
    </x-card>

    <!-- Actions -->
    <div class="flex gap-md">
        <x-button variant="primary" onclick="window.location.href='{{ route('expense.edit', $expense) }}'">
            <i class="fas fa-edit"></i>
            Edit
        </x-button>

        <x-button variant="outline" onclick="confirmDelete()" style="border-color: var(--color-error); color: var(--color-error);">
            <i class="fas fa-trash"></i>
            Hapus
        </x-button>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteForm" action="{{ route('expense.destroy', $expense) }}" method="POST" style="display: none;">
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
