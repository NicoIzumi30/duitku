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
                @if(Auth::user()->photo)
                    <img src="{{ Auth::user()->photo }}" alt="Profile Photo" class="profile-photo show">
                    <div class="profile-photo-placeholder hide">
                        <i class="fas fa-user text-4xl"></i>
                    </div>
                @else
                    <img id="profilePhotoPreview" src="" alt="Profile Photo" class="profile-photo">
                    <div id="profilePhotoPlaceholder" class="profile-photo-placeholder">
                        <i class="fas fa-user text-4xl"></i>
                    </div>
                @endif
            </div>

            <div class="flex-1">
                <p class="text-sm text-muted mb-sm">JPG, PNG atau GIF. Maksimal 2MB.</p>
                <div class="flex gap-sm">
                    <input type="file" id="profilePhotoInput" accept="image/*" style="display: none;" onchange="handlePhotoUpload(event)">
                    <x-button variant="outline" onclick="document.getElementById('profilePhotoInput').click()">
                        <i class="fas fa-upload"></i>
                        Upload Foto
                    </x-button>
                    @if(Auth::user()->photo)
                        <x-button variant="ghost" onclick="removeProfilePhoto()" id="removePhotoBtn">
                            <i class="fas fa-trash"></i>
                            Hapus
                        </x-button>
                    @else
                        <x-button variant="ghost" onclick="removeProfilePhoto()" id="removePhotoBtn" style="display: none;">
                            <i class="fas fa-trash"></i>
                            Hapus
                        </x-button>
                    @endif
                </div>
            </div>
        </div>
    </x-card>

    <!-- Personal Information -->
    <x-card class="mb-md">
        <h2 class="text-lg font-bold mb-md">Informasi Personal</h2>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="photo" id="photoField" value="{{ old('photo', Auth::user()->photo) }}">

            <div class="grid-2">
                <x-field label="Nama Lengkap" name="name" required>
                    <x-input
                        type="text"
                        name="name"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name', Auth::user()->name) }}"
                        required
                    />
                    @error('name')
                        <span class="text-error text-sm">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field label="Email" name="email" required>
                    <x-input
                        type="email"
                        name="email"
                        placeholder="email@example.com"
                        value="{{ old('email', Auth::user()->email) }}"
                        required
                    />
                    @error('email')
                        <span class="text-error text-sm">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field label="Nomor Telepon" name="phone">
                    <x-input
                        type="tel"
                        name="phone"
                        placeholder="08xxxxxxxxxx"
                        value="{{ old('phone', Auth::user()->phone) }}"
                    />
                    @error('phone')
                        <span class="text-error text-sm">{{ $message }}</span>
                    @enderror
                </x-field>

                <x-field label="Tanggal Lahir" name="birth_date">
                    <x-input
                        type="date"
                        name="birth_date"
                        value="{{ old('birth_date', Auth::user()->birth_date) }}"
                    />
                    @error('birth_date')
                        <span class="text-error text-sm">{{ $message }}</span>
                    @enderror
                </x-field>
            </div>

            <x-field label="Alamat" name="address">
                <x-textarea
                    name="address"
                    placeholder="Masukkan alamat lengkap"
                    rows="3"
                >{{ old('address', Auth::user()->address) }}</x-textarea>
                @error('address')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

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

        <form action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <x-field label="Password Saat Ini" name="current_password" required>
                <x-input
                    type="password"
                    name="current_password"
                    placeholder="Masukkan password saat ini"
                    required
                />
                @error('current_password')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Password Baru" name="new_password" required>
                <x-input
                    type="password"
                    name="new_password"
                    placeholder="Masukkan password baru"
                    required
                />
                @error('new_password')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </x-field>

            <x-field label="Konfirmasi Password Baru" name="new_password_confirmation" required>
                <x-input
                    type="password"
                    name="new_password_confirmation"
                    placeholder="Masukkan ulang password baru"
                    required
                />
            </x-field>

            <div class="flex justify-end mt-md">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-lock"></i>
                    Ubah Password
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
        showProfilePhoto(photoData);

        // Update hidden field
        document.getElementById('photoField').value = photoData;

        window.showToast('Foto siap diupload. Klik "Simpan Perubahan" untuk menyimpan.', 'success', 3000);
    };
    reader.readAsDataURL(file);
}

function showProfilePhoto(photoData) {
    const preview = document.getElementById('profilePhotoPreview');
    const placeholder = document.getElementById('profilePhotoPlaceholder');
    const removeBtn = document.getElementById('removePhotoBtn');

    if (preview && placeholder && removeBtn) {
        preview.src = photoData;
        preview.classList.add('show');
        placeholder.classList.add('hide');
        removeBtn.style.display = 'inline-flex';
    }
}

function removeProfilePhoto() {
    if (!confirm('Hapus foto profil?')) return;

    const preview = document.getElementById('profilePhotoPreview');
    const placeholder = document.getElementById('profilePhotoPlaceholder');
    const removeBtn = document.getElementById('removePhotoBtn');
    const input = document.getElementById('profilePhotoInput');
    const photoField = document.getElementById('photoField');

    if (preview) preview.classList.remove('show');
    if (placeholder) placeholder.classList.remove('hide');
    if (removeBtn) removeBtn.style.display = 'none';
    if (input) input.value = '';
    if (photoField) photoField.value = '';

    window.showToast('Foto akan dihapus. Klik "Simpan Perubahan" untuk menyimpan.', 'success', 2000);
}
</script>
@endpush
