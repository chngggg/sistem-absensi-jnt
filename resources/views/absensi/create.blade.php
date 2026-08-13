@extends('layouts.app')

@section('title', 'Tambah Absensi - J&T Express')

@section('header-title', 'Tambah Data Absensi')
@section('header-subtitle', 'Isi data presensi karyawan')

@section('content')
<div class="table-container" style="max-width: 700px; margin: 0 auto;">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px; border-bottom: 2px solid #f0e0e0; padding-bottom: 15px;">
        <div style="background: #cc0000; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
            <i class="fas fa-plus-circle" style="font-size: 18px;"></i>
        </div>
        <div>
            <h3 style="color: #cc0000; margin: 0; font-size: 20px;">Form Tambah Absensi</h3>
            <small style="color: #999;">Lengkapi data presensi di bawah ini</small>
        </div>
    </div>

    <form action="{{ route('absensi.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="user_id" style="color: #333; font-weight: 600;">
                <i class="fas fa-user" style="color: #cc0000; width: 18px;"></i> Karyawan <span style="color: #dc3545;">*</span>
            </label>
            <select name="user_id" id="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
                <option value="">Pilih Karyawan</option>
                @foreach($karyawan as $k)
                <option value="{{ $k->id }}" {{ old('user_id') == $k->id ? 'selected' : '' }}>
                    {{ $k->name }} ({{ $k->kode_karyawan ?? $k->nip }})
                </option>
                @endforeach
            </select>
            @error('user_id')
            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="tanggal" style="color: #333; font-weight: 600;">
                <i class="fas fa-calendar-alt" style="color: #cc0000; width: 18px;"></i> Tanggal <span style="color: #dc3545;">*</span>
            </label>
            <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                value="{{ old('tanggal', date('Y-m-d')) }}" required>
            @error('tanggal')
            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="jam_masuk" style="color: #333; font-weight: 600;">
                    <i class="fas fa-sign-in-alt" style="color: #28a745; width: 18px;"></i> Jam Masuk
                </label>
                <input type="time" name="jam_masuk" id="jam_masuk" class="form-control @error('jam_masuk') is-invalid @enderror"
                    value="{{ old('jam_masuk') }}">
                @error('jam_masuk')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jam_keluar" style="color: #333; font-weight: 600;">
                    <i class="fas fa-sign-out-alt" style="color: #dc3545; width: 18px;"></i> Jam Keluar
                </label>
                <input type="time" name="jam_keluar" id="jam_keluar" class="form-control @error('jam_keluar') is-invalid @enderror"
                    value="{{ old('jam_keluar') }}">
                @error('jam_keluar')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="status" style="color: #333; font-weight: 600;">
                <i class="fas fa-check-circle" style="color: #cc0000; width: 18px;"></i> Status <span style="color: #dc3545;">*</span>
            </label>
            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                <option value="hadir" {{ old('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="izin" {{ old('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                <option value="sakit" {{ old('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="alfa" {{ old('status') == 'alfa' ? 'selected' : '' }}>Alfa</option>
            </select>
            @error('status')
            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="keterangan" style="color: #333; font-weight: 600;">
                <i class="fas fa-comment" style="color: #cc0000; width: 18px;"></i> Keterangan
            </label>
            <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                rows="3" placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>
            @error('keterangan')
            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
            @enderror
        </div>

        <div style="display: flex; gap: 12px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #f0e0e0;">
            <button type="submit" class="btn btn-primary" style="padding: 10px 30px;">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('absensi.index') }}" class="btn btn-danger" style="padding: 10px 30px;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection