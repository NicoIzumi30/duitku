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
            <form id="registerForm">
                <x-field label="Nama Lengkap" name="name">
                    <x-input
                        type="text"
                        name="name"
                        placeholder="Nama Anda"
                        required
                    />
                </x-field>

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
                        placeholder="Minimal 8 karakter"
                        required
                    />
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');

    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const password = document.querySelector('[name="password"]').value;
        const passwordConfirmation = document.querySelector('[name="password_confirmation"]').value;

        // Validasi sederhana
        if (password !== passwordConfirmation) {
            if (typeof Notify !== 'undefined') {
                new Notify({
                    status: 'error',
                    title: 'Error',
                    text: 'Password tidak sama',
                    effect: 'fade',
                    speed: 300,
                    autoclose: true,
                    autotimeout: 3000
                });
            } else {
                alert('Password tidak sama');
            }
            return;
        }

        if (password.length < 8) {
            if (typeof Notify !== 'undefined') {
                new Notify({
                    status: 'error',
                    title: 'Error',
                    text: 'Password minimal 8 karakter',
                    effect: 'fade',
                    speed: 300,
                    autoclose: true,
                    autotimeout: 3000
                });
            } else {
                alert('Password minimal 8 karakter');
            }
            return;
        }

        // Mock register - langsung redirect ke onboarding
        window.location.href = '{{ route("onboarding") }}';
    });
});
</script>
@endpush
