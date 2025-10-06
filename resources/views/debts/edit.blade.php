@extends('layouts.main', ['title' => 'Edit Hutang - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-md mb-sm">
            <a href="{{ route('debts.show', $debt) }}" class="text-muted hover:text-white">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold">Edit Hutang</h1>
        </div>
        <p class="text-muted text-sm">Ubah data hutang Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form action="{{ route('debts.update', $debt) }}" method="POST">
            @csrf
            @method('PUT')

            <x-field label="Nama Hutang" name="name" required help="Contoh: Hutang Modal Usaha, Pinjaman Renovasi Rumah">
                <x-input
                    type="text"
                    name="name"
                    placeholder="Masukkan nama hutang"
                    value="{{ old('name', $debt->name) }}"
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
                    value="{{ old('amount', $debt->amount) }}"
                    required
                    min="0"
                />
                @error('amount')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Pemberi Pinjaman" name="creditor" required help="Nama orang atau lembaga yang memberikan pinjaman">
                <x-input
                    type="text"
                    name="creditor"
                    placeholder="Contoh: Bank BCA, Budi Santoso"
                    value="{{ old('creditor', $debt->creditor) }}"
                    required
                />
                @error('creditor')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Tanggal Pinjam" name="date" required>
                <x-input
                    type="date"
                    name="date"
                    value="{{ old('date', $debt->date) }}"
                    required
                />
                @error('date')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Jatuh Tempo" name="due_date" help="Opsional - Tanggal batas pelunasan">
                <x-input
                    type="date"
                    name="due_date"
                    value="{{ old('due_date', $debt->due_date) }}"
                />
                @error('due_date')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Dana Masuk" name="account_id" help="Pilih akun tujuan dana pinjaman">
                <x-select name="account_id">
                    <option value="">Pilih Akun</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ old('account_id', $debt->account_id) == $account->id ? 'selected' : '' }}>
                            {{ $account->name }}
                        </option>
                    @endforeach
                </x-select>
                @error('account_id')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Catatan" name="notes" help="Opsional - Catatan tambahan">
                <x-textarea
                    name="notes"
                    placeholder="Catatan tambahan (opsional)"
                    rows="3"
                >{{ old('notes', $debt->notes) }}</x-textarea>
                @error('notes')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Foto Bukti" name="photo" help="Opsional - Upload foto nota, kontrak, atau bukti lainnya">
                <x-upload name="photo" accept="image/*" />
                @if($debt->photo)
                    <div class="mt-sm">
                        <img src="{{ $debt->photo }}" alt="Current photo" style="max-width: 200px; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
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
                <a href="{{ route('debts.index') }}" class="flex-1">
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
