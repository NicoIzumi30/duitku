@extends('layouts.main', ['title' => 'Tambah Pemasukan - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('income.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Tambah Pemasukan</h1>
        <p class="text-muted text-sm">Catat pemasukan baru Anda</p>
    </div>

    <!-- Form -->
    <x-card>
        <form action="{{ route('income.store') }}" method="POST" id="incomeForm">
            @csrf

            <x-field label="Judul Pemasukan" name="title">
                <x-input
                    type="text"
                    name="title"
                    placeholder="Contoh: Gaji Bulanan"
                    value="{{ old('title') }}"
                    required
                />
                @error('title')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Tanggal" name="date">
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

            <x-field label="Nominal" name="amount">
                <x-input
                    type="number"
                    name="amount"
                    placeholder="0"
                    value="{{ old('amount') }}"
                    min="0"
                    step="1000"
                    required
                />
                @error('amount')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Akun" name="account_id">
                <x-select name="account_id" required>
                    <option value="">Pilih Akun</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ old('account_id') == $account->id ? 'selected' : '' }}>
                            {{ $account->name }} (Rp {{ number_format($account->balance, 0, ',', '.') }})
                        </option>
                    @endforeach
                </x-select>
                @error('account_id')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Kategori" name="category_id">
                <x-select name="category_id">
                    <option value="">Pilih Kategori (Opsional)</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </x-select>
                @error('category_id')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Catatan (Opsional)" name="notes">
                <x-textarea
                    name="notes"
                    placeholder="Tambahkan catatan..."
                >{{ old('notes') }}</x-textarea>
                @error('notes')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Upload Foto (Opsional)" name="photo">
                <x-upload name="photo" label="Klik atau seret foto bukti" accept="image/*" />
                @error('photo')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-save"></i>
                    Simpan
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('income.index') }}'">
                    Batal
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
