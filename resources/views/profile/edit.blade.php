@extends('layouts.app')

@section('title', 'Edit Profile - J&T Express')

@section('header-title', 'Edit Profile')
@section('header-subtitle', 'Perbarui informasi akun Anda')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
    <!-- LEFT: Form Edit Profile -->
    <div class="table-container">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px; border-bottom: 2px solid #f0e0e0; padding-bottom: 15px;">
            <div style="background: #cc0000; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                <i class="fas fa-user-edit" style="font-size: 18px;"></i>
            </div>
            <div>
                <h3 style="color: #cc0000; margin: 0; font-size: 20px;">Edit Profile</h3>
                <small style="color: #999;">Perbarui data diri Anda</small>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="name" style="color: #333; font-weight: 600;">
                    <i class="fas fa-user" style="color: #cc0000; width: 18px;"></i> Nama Lengkap <span style="color: #dc3545;">*</span>
                </label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}" required>
                @error('name')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" style="color: #333; font-weight: 600;">
                    <i class="fas fa-envelope" style="color: #cc0000; width: 18px;"></i> Email <span style="color: #dc3545;">*</span>
                </label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}" required>
                @error('email')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="no_telepon" style="color: #333; font-weight: 600;">
                    <i class="fas fa-phone" style="color: #cc0000; width: 18px;"></i> No. Telepon
                </label>
                <input type="text" name="no_telepon" id="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror"
                    value="{{ old('no_telepon', $user->no_telepon) }}" placeholder="Contoh: 081234567890">
                @error('no_telepon')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" style="color: #333; font-weight: 600;">
                    <i class="fas fa-camera" style="color: #cc0000; width: 18px;"></i> Foto Profil
                </label>
                @if($user->foto)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . $user->foto) }}"
                        alt="Foto saat ini"
                        style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid #cc0000;">
                    <br>
                    <small style="color: #999;">Foto saat ini</small>
                </div>
                @endif
                <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror"
                    accept="image/jpeg,image/png,image/jpg">
                <small style="color: #999; font-size: 12px; display: block; margin-top: 4px;">
                    <i class="fas fa-info-circle"></i> Format: JPG, PNG (Max 2MB)
                </small>
                @error('foto')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div style="display: flex; gap: 12px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #f0e0e0;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 30px;">
                    <i class="fas fa-save"></i> Update Profile
                </button>
                <a href="{{ route('profile.index') }}" class="btn btn-danger" style="padding: 10px 30px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <!-- RIGHT: Form Ubah Password -->
    <div class="table-container">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px; border-bottom: 2px solid #f0e0e0; padding-bottom: 15px;">
            <div style="background: #cc0000; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                <i class="fas fa-key" style="font-size: 18px;"></i>
            </div>
            <div>
                <h3 style="color: #cc0000; margin: 0; font-size: 20px;">Ubah Password</h3>
                <small style="color: #999;">Ganti password akun Anda</small>
            </div>
        </div>

        <form action="{{ route('profile.update-password') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="current_password" style="color: #333; font-weight: 600;">
                    <i class="fas fa-lock" style="color: #cc0000; width: 18px;"></i> Password Lama <span style="color: #dc3545;">*</span>
                </label>
                <input type="password" name="current_password" id="current_password"
                    class="form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password" style="color: #333; font-weight: 600;">
                    <i class="fas fa-key" style="color: #cc0000; width: 18px;"></i> Password Baru <span style="color: #dc3545;">*</span>
                </label>
                <input type="password" name="new_password" id="new_password"
                    class="form-control @error('new_password') is-invalid @enderror" required>
                <small style="color: #999; font-size: 12px; display: block; margin-top: 4px;">
                    <i class="fas fa-info-circle"></i> Minimal 6 karakter
                </small>
                @error('new_password')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password_confirmation" style="color: #333; font-weight: 600;">
                    <i class="fas fa-check-circle" style="color: #cc0000; width: 18px;"></i> Konfirmasi Password Baru <span style="color: #dc3545;">*</span>
                </label>
                <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                    class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px;">
                <i class="fas fa-key"></i> Ubah Password
            </button>
        </form>
    </div>
</div>
@endsection