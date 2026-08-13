@extends('layouts.app')

@section('title', 'Detail Absensi - J&T Express')

@section('header-title', 'Detail Absensi')
@section('header-subtitle', 'Informasi lengkap data presensi')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
    <!-- LEFT: Info Karyawan -->
    <div class="table-container">
        <h3 style="color: #cc0000; margin-bottom: 20px; border-bottom: 2px solid #f0e0e0; padding-bottom: 10px;">
            <i class="fas fa-user"></i> Informasi Karyawan
        </h3>

        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: #cc0000; color: white; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                {{ strtoupper(substr($absensi->user->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-weight: 700; color: #333; font-size: 18px;">{{ $absensi->user->name }}</div>
                <div style="color: #666; font-size: 14px;">{{ $absensi->user->jabatan }}</div>
                <div style="color: #999; font-size: 13px;">
                    <span style="background: #ffd700; color: #cc0000; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                        {{ $absensi->user->kode_karyawan ?? $absensi->user->nip }}
                    </span>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <div style="padding: 10px; background: #f8f4f4; border-radius: 8px;">
                <label style="color: #999; font-size: 11px; text-transform: uppercase;">Email</label>
                <p style="font-weight: 600; color: #333; margin-top: 3px;">{{ $absensi->user->email }}</p>
            </div>
            <div style="padding: 10px; background: #f8f4f4; border-radius: 8px;">
                <label style="color: #999; font-size: 11px; text-transform: uppercase;">No. Telepon</label>
                <p style="font-weight: 600; color: #333; margin-top: 3px;">{{ $absensi->user->no_telepon ?? '-' }}</p>
            </div>
            <div style="padding: 10px; background: #f8f4f4; border-radius: 8px;">
                <label style="color: #999; font-size: 11px; text-transform: uppercase;">Unit Kerja</label>
                <p style="font-weight: 600; color: #333; margin-top: 3px;">{{ $absensi->user->unit_kerja ?? '-' }}</p>
            </div>
            <div style="padding: 10px; background: #f8f4f4; border-radius: 8px;">
                <label style="color: #999; font-size: 11px; text-transform: uppercase;">Lokasi Kerja</label>
                <p style="font-weight: 600; color: #333; margin-top: 3px;">{{ $absensi->user->lokasi_kerja ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- RIGHT: Detail Absensi -->
    <div class="table-container">
        <h3 style="color: #cc0000; margin-bottom: 20px; border-bottom: 2px solid #f0e0e0; padding-bottom: 10px;">
            <i class="fas fa-clipboard-check"></i> Detail Presensi
        </h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div style="padding: 15px; background: #f8f4f4; border-radius: 8px; text-align: center;">
                <label style="color: #999; font-size: 11px; text-transform: uppercase;">Tanggal</label>
                <p style="font-weight: 700; color: #333; font-size: 18px; margin-top: 5px;">{{ $absensi->tanggal->format('d/m/Y') }}</p>
            </div>
            <div style="padding: 15px; background: #f8f4f4; border-radius: 8px; text-align: center;">
                <label style="color: #999; font-size: 11px; text-transform: uppercase;">Status</label>
                <p style="margin-top: 5px;">
                    <span style="background: {{ $absensi->status == 'hadir' ? '#28a745' : ($absensi->status == 'izin' ? '#ffc107' : ($absensi->status == 'sakit' ? '#17a2b8' : '#dc3545')) }}; 
                                 color: white; 
                                 padding: 4px 16px; 
                                 border-radius: 12px; 
                                 font-size: 14px; 
                                 text-transform: capitalize;
                                 display: inline-block;
                                 font-weight: 600;">
                        {{ $absensi->status }}
                    </span>
                </p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
            <div style="padding: 15px; background: #d4edda; border-radius: 8px; text-align: center; border-left: 4px solid #28a745;">
                <label style="color: #155724; font-size: 11px; text-transform: uppercase;">
                    <i class="fas fa-sign-in-alt"></i> Jam Masuk
                </label>
                <p style="font-weight: 700; color: #155724; font-size: 20px; margin-top: 5px;">
                    {{ $absensi->jam_masuk ? date('H:i', strtotime($absensi->jam_masuk)) : '-' }}
                </p>
            </div>
            <div style="padding: 15px; background: #f8d7da; border-radius: 8px; text-align: center; border-left: 4px solid #dc3545;">
                <label style="color: #721c24; font-size: 11px; text-transform: uppercase;">
                    <i class="fas fa-sign-out-alt"></i> Jam Keluar
                </label>
                <p style="font-weight: 700; color: #721c24; font-size: 20px; margin-top: 5px;">
                    {{ $absensi->jam_keluar ? date('H:i', strtotime($absensi->jam_keluar)) : '-' }}
                </p>
            </div>
        </div>

        <!-- Informasi Tambahan -->
        <div style="margin-top: 20px; padding: 15px; background: #f8f4f4; border-radius: 8px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div>
                    <label style="color: #999; font-size: 11px; text-transform: uppercase;">Metode Absen</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px;">
                        @if($absensi->metode_absen)
                        <span style="background: #e9ecef; padding: 3px 12px; border-radius: 12px; font-size: 12px; color: #495057;">
                            <i class="fas {{ $absensi->metode_absen == 'qr' ? 'fa-qrcode' : ($absensi->metode_absen == 'face' ? 'fa-user-check' : 'fa-pen') }}"></i>
                            {{ ucfirst($absensi->metode_absen) }}
                        </span>
                        @else
                        <span style="color: #999;">Manual</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label style="color: #999; font-size: 11px; text-transform: uppercase;">Validasi Radius</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px;">
                        @if($absensi->validasi_radius)
                        <span style="color: #28a745;">✅ Dalam radius</span>
                        @else
                        <span style="color: #dc3545;">❌ Di luar radius</span>
                        @endif
                    </p>
                </div>
                @if($absensi->jarak_masuk)
                <div>
                    <label style="color: #999; font-size: 11px; text-transform: uppercase;">Jarak Saat Masuk</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px;">{{ round($absensi->jarak_masuk, 2) }} meter</p>
                </div>
                @endif
                @if($absensi->jarak_keluar)
                <div>
                    <label style="color: #999; font-size: 11px; text-transform: uppercase;">Jarak Saat Keluar</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px;">{{ round($absensi->jarak_keluar, 2) }} meter</p>
                </div>
                @endif
            </div>
        </div>

        @if($absensi->keterangan)
        <div style="margin-top: 15px; padding: 15px; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107;">
            <label style="color: #856404; font-size: 11px; text-transform: uppercase;">
                <i class="fas fa-comment"></i> Keterangan
            </label>
            <p style="color: #856404; margin-top: 5px;">{{ $absensi->keterangan }}</p>
        </div>
        @endif

        <!-- Tombol Aksi -->
        <div style="display: flex; gap: 10px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #f0e0e0;">
            <a href="{{ route('absensi.edit', $absensi->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('absensi.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection