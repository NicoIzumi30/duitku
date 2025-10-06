@extends('layouts.auth', ['title' => 'Register - duit.ku'])

@section('content')
<div class="auth-container fade-in">
    <div class="auth-box slide-up">
        <x-card>
            <!-- Logo / Brand -->
            <div class="text-center mb-xl">
                <h1 class="text-2xl font-bold mb-sm">duit.ku</h1>
                <p class="text-muted text-sm">Buat akun baru untuk mulai</p>
            </div>

            <!-- Register Form -->
            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <x-field label="Nama Lengkap" name="name">
                    <x-input
                        type="text"
                        name="name"
                        placeholder="Nama Anda"
                        value="{{ old('name') }}"
                        required
                    />
                    @error('name')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field label="Email" name="email">
                    <x-input
                        type="email"
                        name="email"
                        placeholder="email@example.com"
                        value="{{ old('email') }}"
                        required
                    />
                    @error('email')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field label="Password" name="password">
                    <x-input
                        type="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        required
                    />
                    @error('password')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field label="Konfirmasi Password" name="password_confirmation">
                    <x-input
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    />
                </x-field>

                <x-button type="submit" variant="primary" :full="true" class="mb-md">
                    <i class="fas fa-user-plus"></i>
                    Daftar
                </x-button>

                <div class="text-center text-sm">
                    <span class="text-muted">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="font-semibold">Masuk</a>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection

