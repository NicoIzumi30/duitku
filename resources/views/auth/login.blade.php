@extends('layouts.auth', ['title' => 'Login - duit.ku'])

@section('content')
<div class="auth-container fade-in">
    <div class="auth-box slide-up">
        <x-card>
            <!-- Logo / Brand -->
            <div class="text-center mb-xl">
                <h1 class="text-2xl font-bold mb-sm">duit.ku</h1>
                <p class="text-muted text-sm">Kelola keuangan Anda dengan mudah</p>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login.post') }}" method="POST">
                @csrf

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
                        placeholder="Masukkan password"
                        required
                    />
                    @error('password')
                        <span class="text-xs" style="color: #dc2626;">{{ $message }}</span>
                    @enderror
                </x-field>

                <div class="mb-md">
                    <label class="flex items-center gap-sm">
                        <input type="checkbox" name="remember" value="1">
                        <span class="text-sm">Ingat saya</span>
                    </label>
                </div>

                <x-button type="submit" variant="primary" :full="true" class="mb-md">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk
                </x-button>

                <div class="text-center text-sm">
                    <span class="text-muted">Belum punya akun?</span>
                    <a href="{{ route('register') }}" class="font-semibold">Daftar</a>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection

