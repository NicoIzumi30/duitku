@extends('layouts.main', ['title' => 'Edit Kategori - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <a href="{{ route('categories.index') }}" class="text-sm text-muted mb-sm" style="display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold mb-sm">Edit Kategori</h1>
        <p class="text-muted text-sm">Ubah detail kategori</p>
    </div>

    <!-- Form -->
    <x-card>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <x-field label="Nama Kategori" name="name">
                <x-input
                    type="text"
                    name="name"
                    placeholder="Contoh: Gaji, Makanan, Transport"
                    value="{{ old('name', $category->name) }}"
                    required
                />
                @error('name')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Tipe Kategori" name="type">
                <x-select name="type" required>
                    <option value="">Pilih Tipe</option>
                    <option value="income" {{ old('type', $category->type) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ old('type', $category->type) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </x-select>
                @error('type')
                    <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                @enderror
            </x-field>

            <div class="flex gap-md mt-lg">
                <x-button type="submit" variant="primary" :full="true">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </x-button>
                <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('categories.index') }}'">
                    Batal
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
