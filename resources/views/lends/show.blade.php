@extends('layouts.main', ['title' => 'Detail Piutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('lends.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Detail Piutang</h1>
        <p class="text-muted text-sm">Informasi lengkap piutang</p>
    </div>

    <!-- Detail Card -->
    <x-card class="mb-lg">
        <div class="mb-md">
            <h2 class="text-xl font-bold mb-sm">{{ $lend->name }}</h2>
            <x-badge :type="$lend->status" />
        </div>

        <div class="mb-lg">
            <div class="text-2xl font-bold" style="color: #22c55e;">Rp {{ number_format($lend->amount, 0, ',', '.') }}</div>
        </div>

        <div class="grid-2 mb-lg">
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Peminjam</div>
                <div>{{ $lend->borrower }}</div>
            </div>

            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Tanggal Pinjam</div>
                <div>{{ \Carbon\Carbon::parse($lend->date)->format('d F Y') }}</div>
            </div>

            @if($lend->source)
            <div class="mb-md">
                <div class="text-sm text-muted mb-xs">Dana Keluar</div>
                <div>{{ $lend->source }}</div>
            </div>
            @endif
        </div>

        @if($lend->notes)
        <div class="mb-lg">
            <div class="text-sm text-muted mb-xs">Catatan</div>
            <p>{{ $lend->notes }}</p>
        </div>
        @endif

        @if($lend->photo)
        <div>
            <div class="text-sm text-muted mb-xs">Foto Bukti</div>
            <img src="{{ $lend->photo }}" alt="Bukti" style="max-width: 100%; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        </div>
        @endif
    </x-card>

    <!-- Actions -->
    <div class="flex gap-md mb-md">
        <x-button variant="primary" onclick="window.location.href='{{ route('lends.edit', $lend) }}'">
            <i class="fas fa-edit"></i>
            Edit
        </x-button>

        @if($lend->status === 'ongoing')
        <form action="{{ route('lends.mark-as-returned', $lend) }}" method="POST" style="display: inline;">
            @csrf
            <x-button type="submit" variant="outline">
                <i class="fas fa-check-circle"></i>
                Kembali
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
<form id="deleteForm" action="{{ route('lends.destroy', $lend) }}" method="POST" style="display: none;">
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
