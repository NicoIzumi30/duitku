@extends('layouts.main', ['title' => 'Edit Pengeluaran - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('expense.show', $expense) }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Edit Pengeluaran</h1>
        <p class="text-muted text-sm">Ubah data pengeluaran Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form action="{{ route('expense.update', $expense) }}" method="POST">
            @csrf
            @method('PUT')

            <x-field label="Nama Pengeluaran" name="title">
                <x-input
                    type="text"
                    name="title"
                    placeholder="Contoh: Belanja Bulanan"
                    value="{{ old('title', $expense->title) }}"
                    required
                />
                @error('title')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Tanggal" name="date">
                <x-input
                    type="date"
                    name="date"
                    value="{{ old('date', $expense->date) }}"
                    required
                />
                @error('date')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Nominal" name="amount">
                <x-input
                    type="number"
                    name="amount"
                    placeholder="0"
                    min="0"
                    step="1000"
                    value="{{ old('amount', $expense->amount) }}"
                    required
                />
                @error('amount')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Akun" name="account_id">
                <x-select name="account_id" required>
                    <option value="">Pilih Akun</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ old('account_id', $expense->account_id) == $account->id ? 'selected' : '' }}>
                            {{ $account->name }} (Rp {{ number_format($account->balance, 0, ',', '.') }})
                        </option>
                    @endforeach
                </x-select>
                @error('account_id')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Kategori" name="category_id">
                <x-select name="category_id">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </x-select>
                @error('category_id')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Catatan (Opsional)" name="notes">
                <x-textarea
                    name="notes"
                    placeholder="Tambahkan catatan..."
                >{{ old('notes', $expense->notes) }}</x-textarea>
                @error('notes')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Upload Foto (Opsional)" name="photo">
                <x-upload name="photo" label="Klik atau seret foto bukti" accept="image/*" />
                @if($expense->photo)
                    <div class="mt-sm">
                        <img src="{{ $expense->photo }}" alt="Current photo" style="max-width: 200px; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                    </div>
                @endif
                @error('photo')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-save"></i>
                    Simpan
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('expense.index') }}'">
                    Batal
                </x-button>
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
    const label = wrapper.querySelector('.upload-label');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.style.display = 'block';
            label.style.display = 'none';
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function removePreview(button) {
    const wrapper = button.closest('.upload-wrapper');
    const preview = wrapper.querySelector('.upload-preview');
    const input = wrapper.querySelector('.upload-input');
    const label = wrapper.querySelector('.upload-label');

    input.value = '';
    preview.style.display = 'none';
    label.style.display = 'block';
}
</script>
@endpush
