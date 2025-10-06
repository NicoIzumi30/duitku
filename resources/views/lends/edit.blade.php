@extends('layouts.main', ['title' => 'Edit Piutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-md mb-sm">
            <a href="{{ route('lends.show', $lend) }}" class="text-muted hover:text-white">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold">Edit Piutang</h1>
        </div>
        <p class="text-muted text-sm">Ubah data piutang Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form action="{{ route('lends.update', $lend) }}" method="POST">
            @csrf
            @method('PUT')

            <x-field label="Nama Piutang" name="name" required help="Contoh: Pinjaman Modal Usaha, Pinjaman Uang Kuliah">
                <x-input
                    type="text"
                    name="name"
                    placeholder="Masukkan nama piutang"
                    value="{{ old('name', $lend->name) }}"
                    required
                />
                @error('name')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Nominal" name="amount" required>
                <x-input
                    type="number"
                    name="amount"
                    placeholder="0"
                    value="{{ old('amount', $lend->amount) }}"
                    required
                    min="0"
                />
                @error('amount')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Peminjam" name="borrower" required help="Nama orang yang meminjam">
                <x-input
                    type="text"
                    name="borrower"
                    placeholder="Contoh: Budi Santoso, PT. ABC"
                    value="{{ old('borrower', $lend->borrower) }}"
                    required
                />
                @error('borrower')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Tanggal Pinjam" name="date" required>
                <x-input
                    type="date"
                    name="date"
                    value="{{ old('date', $lend->date) }}"
                    required
                />
                @error('date')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Dana Keluar" name="source" help="Dari mana dana pinjaman keluar">
                <x-select name="source">
                    <option value="">Pilih Dana Keluar</option>
                    <option value="Bank" {{ old('source', $lend->source) == 'Bank' ? 'selected' : '' }}>Bank</option>
                    <option value="Cash" {{ old('source', $lend->source) == 'Cash' ? 'selected' : '' }}>Cash</option>
                </x-select>
                @error('source')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Catatan" name="notes" help="Opsional - Catatan tambahan">
                <x-textarea
                    name="notes"
                    placeholder="Catatan tambahan (opsional)"
                    rows="3"
                >{{ old('notes', $lend->notes) }}</x-textarea>
                @error('notes')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Foto Bukti" name="photo" help="Opsional - Upload foto nota, kontrak, atau bukti lainnya">
                <x-upload name="photo" accept="image/*" />
                @if($lend->photo)
                    <div class="mt-sm">
                        <img src="{{ $lend->photo }}" alt="Current photo" style="max-width: 200px; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                    </div>
                @endif
                @error('photo')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" fullWidth>
                    <i class="fas fa-save"></i>
                    Simpan
                </x-button>
                <a href="{{ route('lends.index') }}" class="flex-1">
                    <x-button type="button" variant="ghost" fullWidth>
                        Batal
                    </x-button>
                </a>
            </div>
        </form>
    </x-card>
</div>
@endsection

@push('scripts')
<script>
function previewFile(input) {
    const wrapper = input.closest('.upload-wrapper');
    const preview = wrapper.querySelector('.upload-preview');
    const previewImage = wrapper.querySelector('.upload-preview-image');
    const uploadLabel = wrapper.querySelector('.upload-label');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.style.display = 'block';
            uploadLabel.style.display = 'none';
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function removePreview(button) {
    const wrapper = button.closest('.upload-wrapper');
    const input = wrapper.querySelector('.upload-input');
    const preview = wrapper.querySelector('.upload-preview');
    const uploadLabel = wrapper.querySelector('.upload-label');

    input.value = '';
    preview.style.display = 'none';
    uploadLabel.style.display = 'flex';
}
</script>
@endpush
