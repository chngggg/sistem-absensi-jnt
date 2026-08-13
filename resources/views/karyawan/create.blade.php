@extends('layouts.app')

@section('title', 'Tambah Karyawan - J&T Express')

@section('header-title', 'Tambah Karyawan Baru')
@section('header-subtitle', 'Isi data karyawan baru untuk sistem presensi J&T Express')

@section('content')
<div class="table-container" style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px; border-bottom: 2px solid #f0e0e0; padding-bottom: 15px;">
        <div style="background: #cc0000; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
            <i class="fas fa-user-plus" style="font-size: 18px;"></i>
        </div>
        <div>
            <h3 style="color: #cc0000; margin: 0; font-size: 20px;">Form Tambah Karyawan</h3>
            <small style="color: #999;">Lengkapi data di bawah ini</small>
        </div>
    </div>

    <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Kolom Kiri -->
            <div>
                <div class="form-group">
                    <label for="name" style="color: #333; font-weight: 600;">
                        <i class="fas fa-user" style="color: #cc0000; width: 18px;"></i> Nama Lengkap <span style="color: #dc3545;">*</span>
                    </label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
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
                        value="{{ old('email') }}" placeholder="Masukkan alamat email" required>
                    @error('email')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nip" style="color: #333; font-weight: 600;">
                        <i class="fas fa-id-card" style="color: #cc0000; width: 18px;"></i> NIP (Nomor Induk Pegawai) <span style="color: #dc3545;">*</span>
                    </label>
                    <input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror"
                        value="{{ old('nip') }}" placeholder="KRY001" required>
                    @error('nip')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jabatan" style="color: #333; font-weight: 600;">
                        <i class="fas fa-briefcase" style="color: #cc0000; width: 18px;"></i> Jabatan <span style="color: #dc3545;">*</span>
                    </label>
                    <select name="jabatan" id="jabatan" class="form-control @error('jabatan') is-invalid @enderror" required>
                        <option value="">Pilih Jabatan</option>
                        <option value="Administrator" {{ old('jabatan') == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                        <option value="Supervisor" {{ old('jabatan') == 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                        <option value="Kurir" {{ old('jabatan') == 'Kurir' ? 'selected' : '' }}>Kurir</option>
                        <option value="Sortir" {{ old('jabatan') == 'Sortir' ? 'selected' : '' }}>Sortir</option>
                        <option value="Staff Operasional" {{ old('jabatan') == 'Staff Operasional' ? 'selected' : '' }}>Staff Operasional</option>
                        <option value="Staff Administrasi" {{ old('jabatan') == 'Staff Administrasi' ? 'selected' : '' }}>Staff Administrasi</option>
                    </select>
                    @error('jabatan')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div>
                <div class="form-group">
                    <label for="no_telepon" style="color: #333; font-weight: 600;">
                        <i class="fas fa-phone" style="color: #cc0000; width: 18px;"></i> No. Telepon <span style="color: #dc3545;">*</span>
                    </label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror"
                        value="{{ old('no_telepon') }}" placeholder="0812345*****" required>
                    @error('no_telepon')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="unit_kerja" style="color: #333; font-weight: 600;">
                        <i class="fas fa-building" style="color: #cc0000; width: 18px;"></i> Unit Kerja
                    </label>
                    <input type="text" name="unit_kerja" id="unit_kerja" class="form-control @error('unit_kerja') is-invalid @enderror"
                        value="{{ old('unit_kerja') }}" placeholder="Semarang">
                    @error('unit_kerja')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="lokasi_kerja" style="color: #333; font-weight: 600;">
                        <i class="fas fa-map-marker-alt" style="color: #cc0000; width: 18px;"></i> Lokasi Kerja
                    </label>
                    <input type="text" name="lokasi_kerja" id="lokasi_kerja" class="form-control @error('lokasi_kerja') is-invalid @enderror"
                        value="{{ old('lokasi_kerja') }}" placeholder="J&T Cabang Semarang">
                    @error('lokasi_kerja')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" style="color: #333; font-weight: 600;">
                        <i class="fas fa-lock" style="color: #cc0000; width: 18px;"></i> Password <span style="color: #dc3545;">*</span>
                    </label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimal 6 karakter" required>
                    <small style="color: #999; font-size: 12px; display: block; margin-top: 4px;">
                        <i class="fas fa-info-circle"></i> Minimal 6 karakter
                    </small>
                    @error('password')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Foto Profile -->
        <div class="form-group" style="margin-top: 10px;">
            <label for="foto" style="color: #333; font-weight: 600;">
                <i class="fas fa-camera" style="color: #cc0000; width: 18px;"></i> Foto Profile
            </label>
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
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('karyawan.index') }}" class="btn btn-danger" style="padding: 10px 30px;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection