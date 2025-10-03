@extends('layouts.main', ['title' => 'Profil - duit.ku'])

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-lg">
        <h1 class="text-2xl font-bold mb-sm">Profil Saya</h1>
        <p class="text-muted text-sm">Kelola informasi profil dan pengaturan akun Anda</p>
    </div>

    <!-- Profile Photo -->
    <x-card class="mb-md">
        <h2 class="text-lg font-bold mb-md">Foto Profil</h2>

        <div class="flex items-center gap-lg">
            <div class="profile-photo-wrapper">
                <img id="profilePhotoPreview" src="" alt="Profile Photo" class="profile-photo">
                <div id="profilePhotoPlaceholder" class="profile-photo-placeholder">
                    <i class="fas fa-user text-4xl"></i>
                </div>
            </div>

            <div class="flex-1">
                <p class="text-sm text-muted mb-sm">JPG, PNG atau GIF. Maksimal 2MB.</p>
                <div class="flex gap-sm">
                    <input type="file" id="profilePhotoInput" accept="image/*" style="display: none;" onchange="handlePhotoUpload(event)">
                    <x-button variant="outline" onclick="document.getElementById('profilePhotoInput').click()">
                        <i class="fas fa-upload"></i>
                        Upload Foto
                    </x-button>
                    <x-button variant="ghost" onclick="removeProfilePhoto()" id="removePhotoBtn" style="display: none;">
                        <i class="fas fa-trash"></i>
                        Hapus
                    </x-button>
                </div>
            </div>
        </div>
    </x-card>

    <!-- Personal Information -->
    <x-card class="mb-md">
        <h2 class="text-lg font-bold mb-md">Informasi Personal</h2>

        <form id="profileForm" onsubmit="handleProfileSubmit(event)">
            <div class="grid-2">
                <!-- Nama Lengkap -->
                <x-field label="Nama Lengkap" name="fullName" required>
                    <x-input
                        type="text"
                        name="fullName"
                        id="fullName"
                        placeholder="Masukkan nama lengkap"
                        required
                    />
                </x-field>

                <!-- Email -->
                <x-field label="Email" name="email" required>
                    <x-input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="email@example.com"
                        required
                    />
                </x-field>

                <!-- Nomor Telepon -->
                <x-field label="Nomor Telepon" name="phone">
                    <x-input
                        type="tel"
                        name="phone"
                        id="phone"
                        placeholder="08xxxxxxxxxx"
                    />
                </x-field>

                <!-- Tanggal Lahir -->
                <x-field label="Tanggal Lahir" name="birthDate">
                    <x-input
                        type="date"
                        name="birthDate"
                        id="birthDate"
                    />
                </x-field>
            </div>

            <!-- Alamat -->
            <x-field label="Alamat" name="address">
                <x-textarea
                    name="address"
                    id="address"
                    placeholder="Masukkan alamat lengkap"
                    rows="3"
                />
            </x-field>

            <!-- Submit Button -->
            <div class="flex justify-end mt-md">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </x-button>
            </div>
        </form>
    </x-card>

    <!-- Change Password -->
    <x-card class="mb-md">
        <h2 class="text-lg font-bold mb-md">Ubah Password</h2>
        <p class="text-sm text-muted mb-md">Pastikan password Anda kuat dan mudah diingat</p>

        <form id="passwordForm" onsubmit="handlePasswordSubmit(event)">
            <!-- Current Password -->
            <x-field label="Password Saat Ini" name="currentPassword" required>
                <x-input
                    type="password"
                    name="currentPassword"
                    id="currentPassword"
                    placeholder="Masukkan password saat ini"
                    required
                />
            </x-field>

            <!-- New Password -->
            <x-field label="Password Baru" name="newPassword" required>
                <x-input
                    type="password"
                    name="newPassword"
                    id="newPassword"
                    placeholder="Masukkan password baru"
                    required
                />
            </x-field>

            <!-- Confirm Password -->
            <x-field label="Konfirmasi Password Baru" name="confirmPassword" required>
                <x-input
                    type="password"
                    name="confirmPassword"
                    id="confirmPassword"
                    placeholder="Masukkan ulang password baru"
                    required
                />
            </x-field>

            <!-- Submit Button -->
            <div class="flex justify-end mt-md">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-lock"></i>
                    Ubah Password
                </x-button>
            </div>
        </form>
    </x-card>

    <!-- API Key Settings -->
    <x-card>
        <h2 class="text-lg font-bold mb-md">Pengaturan API</h2>
        <p class="text-sm text-muted mb-md">API Key untuk fitur AI Chat (Gemini)</p>

        <form id="apiKeyForm" onsubmit="handleApiKeySubmit(event)">
            <x-field label="Gemini API Key" name="geminiApiKey">
                <x-input
                    type="password"
                    name="geminiApiKey"
                    id="geminiApiKey"
                    placeholder="Masukkan Gemini API Key"
                />
            </x-field>

            <div class="flex items-center justify-between mt-md">
                <a href="https://makersuite.google.com/app/apikey" target="_blank" class="text-sm text-muted hover:text-white">
                    <i class="fas fa-external-link-alt"></i>
                    Dapatkan API Key
                </a>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i>
                    Simpan API Key
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection

@push('styles')
<style>
.profile-photo-wrapper {
    position: relative;
    width: 120px;
    height: 120px;
}

.profile-photo, .profile-photo-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--color-border);
}

.profile-photo-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--color-card-hover);
    color: var(--color-muted);
}

.profile-photo {
    display: none;
}

.profile-photo.show {
    display: block;
}

.profile-photo-placeholder.hide {
    display: none;
}

@media (max-width: 768px) {
    .profile-photo-wrapper {
        width: 100px;
        height: 100px;
    }

    .profile-photo, .profile-photo-placeholder {
        width: 100px;
        height: 100px;
    }

    .profile-photo-placeholder i {
        font-size: 2.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Load profile data
document.addEventListener('DOMContentLoaded', function() {
    loadProfileData();
});

function loadProfileData() {
    if (!window.__state.profile) {
        window.__state.profile = {
            fullName: '',
            email: '',
            phone: '',
            birthDate: '',
            address: '',
            photo: null
        };
    }

    const profile = window.__state.profile;

    // Populate form fields
    document.getElementById('fullName').value = profile.fullName || '';
    document.getElementById('email').value = profile.email || '';
    document.getElementById('phone').value = profile.phone || '';
    document.getElementById('birthDate').value = profile.birthDate || '';
    document.getElementById('address').value = profile.address || '';

    // Load photo
    if (profile.photo) {
        showProfilePhoto(profile.photo);
    }

    // Load API key
    if (window.__state.aiApiKey) {
        document.getElementById('geminiApiKey').value = window.__state.aiApiKey;
    }
}

function handlePhotoUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    // Check file size (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        window.showToast('Ukuran file maksimal 2MB', 'error', 3000);
        return;
    }

    // Check file type
    if (!file.type.startsWith('image/')) {
        window.showToast('File harus berupa gambar', 'error', 3000);
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        const photoData = e.target.result;
        window.__state.profile.photo = photoData;
        window.saveState();
        showProfilePhoto(photoData);
        window.showToast('Foto profil berhasil diupload', 'success', 2000);
    };
    reader.readAsDataURL(file);
}

function showProfilePhoto(photoData) {
    const preview = document.getElementById('profilePhotoPreview');
    const placeholder = document.getElementById('profilePhotoPlaceholder');
    const removeBtn = document.getElementById('removePhotoBtn');

    preview.src = photoData;
    preview.classList.add('show');
    placeholder.classList.add('hide');
    removeBtn.style.display = 'inline-flex';
}

function removeProfilePhoto() {
    if (!confirm('Hapus foto profil?')) return;

    const preview = document.getElementById('profilePhotoPreview');
    const placeholder = document.getElementById('profilePhotoPlaceholder');
    const removeBtn = document.getElementById('removePhotoBtn');
    const input = document.getElementById('profilePhotoInput');

    window.__state.profile.photo = null;
    window.saveState();

    preview.classList.remove('show');
    placeholder.classList.remove('hide');
    removeBtn.style.display = 'none';
    input.value = '';

    window.showToast('Foto profil berhasil dihapus', 'success', 2000);
}

function handleProfileSubmit(event) {
    event.preventDefault();

    const formData = new FormData(event.target);

    window.__state.profile = {
        ...window.__state.profile,
        fullName: formData.get('fullName'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        birthDate: formData.get('birthDate'),
        address: formData.get('address')
    };

    window.saveState();
    window.showToast('Profil berhasil diperbarui', 'success', 2000);
}

function handlePasswordSubmit(event) {
    event.preventDefault();

    const formData = new FormData(event.target);
    const currentPassword = formData.get('currentPassword');
    const newPassword = formData.get('newPassword');
    const confirmPassword = formData.get('confirmPassword');

    // Validation
    if (newPassword !== confirmPassword) {
        window.showToast('Konfirmasi password tidak sesuai', 'error', 3000);
        return;
    }

    if (newPassword.length < 6) {
        window.showToast('Password minimal 6 karakter', 'error', 3000);
        return;
    }

    // Mock password change
    window.showToast('Password berhasil diubah', 'success', 2000);

    // Clear form
    event.target.reset();
}

function handleApiKeySubmit(event) {
    event.preventDefault();

    const formData = new FormData(event.target);
    const apiKey = formData.get('geminiApiKey');

    if (!apiKey) {
        window.showToast('API Key tidak boleh kosong', 'error', 2000);
        return;
    }

    window.__state.aiApiKey = apiKey;
    window.saveState();

    window.showToast('API Key berhasil disimpan', 'success', 2000);
}
</script>
@endpush
