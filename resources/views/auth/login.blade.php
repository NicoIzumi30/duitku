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
            <form id="loginForm">
                <x-field label="Email" name="email">
                    <x-input
                        type="email"
                        name="email"
                        placeholder="email@example.com"
                        required
                    />
                </x-field>

                <x-field label="Password" name="password">
                    <x-input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    />
                </x-field>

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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');

    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Mock login - langsung redirect ke onboarding
        // Cek apakah user sudah onboarding
        const hasOnboarded = window.__state?.hasOnboarded;

        if (hasOnboarded) {
            window.location.href = '{{ route("home") }}';
        } else {
            window.location.href = '{{ route("onboarding") }}';
        }
    });
});
</script>
@endpush
