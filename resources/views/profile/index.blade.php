@extends('layouts.app')

@section('title', 'Profile Saya - J&T Express')

@section('header-title', 'Profile Saya')
@section('header-subtitle', 'Kelola informasi akun Anda')

@section('content')
<div style="display: grid; grid-template-columns: 350px 1fr; gap: 25px;">
    <!-- LEFT: Profile Card -->
    <div class="table-container" style="text-align: center;">
        <!-- Foto Profile -->
        <div style="position: relative; display: inline-block;">
            @if($user->foto)
            <img src="{{ asset('storage/' . $user->foto) }}"
                alt="Foto Profil"
                style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #cc0000;">
            @else
            <div style="width: 150px; height: 150px; border-radius: 50%; background: #cc0000; color: white; display: flex; align-items: center; justify-content: center; font-size: 50px; margin: 0 auto; border: 4px solid #ffd700;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            @endif
            <!-- Badge Role -->
            <div style="position: absolute; bottom: 5px; right: 5px; background: #ffd700; color: #cc0000; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                {{ ucfirst($user->role) }}
            </div>
        </div>

        <!-- Nama & Jabatan -->
        <h3 style="margin-top: 15px; color: #cc0000; font-size: 22px;">{{ $user->name }}</h3>
        <p style="color: #666; font-weight: 500;">{{ $user->jabatan ?? 'Karyawan' }}</p>

        <!-- Kode & NIP -->
        <div style="margin-top: 10px; padding: 10px; background: #f8f4f4; border-radius: 8px;">
            <p style="color: #666; font-size: 13px; margin: 0;">
                <strong style="color: #cc0000;">Kode:</strong> {{ $user->kode_karyawan ?? '-' }}
            </p>
            <p style="color: #666; font-size: 13px; margin: 5px 0 0 0;">
                <strong style="color: #cc0000;">NIP:</strong> {{ $user->nip }}
            </p>
        </div>

        <!-- QR Code -->
        @if($user->qr_code)
        <div style="margin-top: 15px; padding: 15px; background: white; border-radius: 8px; border: 1px solid #eee;">
            <p style="color: #666; font-size: 12px; margin-bottom: 10px;">
                <i class="fas fa-qrcode" style="color: #cc0000;"></i> QR Code Saya
            </p>
            <img src="{{ asset('storage/' . $user->qr_code) }}"
                id="qrCodeImage"
                alt="QR Code Saya"
                style="width: 130px; height: 130px; margin: 0 auto; display: block;"
                onerror="this.style.display='none'; document.getElementById('qr-error-profile').style.display='block';">

            <!-- Error handler jika QR tidak muncul -->
            <div id="qr-error-profile" style="display: none; color: #dc3545; font-size: 12px; margin-top: 5px; text-align: center;">
                <i class="fas fa-exclamation-circle"></i> QR Code tidak ditemukan.
                <a href="{{ route('profile.regenerate-qr') }}" style="color: #cc0000; text-decoration: underline;">
                    Regenerate QR
                </a>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 10px;">
                @if($user->role == 'karyawan')
                <a href="{{ route('absensi.scan') }}" class="btn btn-primary" style="flex: 1; font-size: 12px; text-align: center;">
                    <i class="fas fa-qrcode"></i> Scan untuk Absen
                </a>
                @endif
                <button onclick="downloadQR()" class="btn btn-success" style="flex: 1; font-size: 12px; text-align: center;">
                    <i class="fas fa-download"></i> Download QR
                </button>
            </div>
        </div>
        @else
        <div style="margin-top: 15px; padding: 15px; background: #fff3cd; border-radius: 8px; border: 1px solid #ffc107; text-align: center;">
            <p style="color: #856404; font-size: 13px; margin: 0;">
                <i class="fas fa-exclamation-triangle"></i> QR Code belum tersedia.
                <a href="{{ route('profile.regenerate-qr') }}" style="color: #cc0000; text-decoration: underline; font-weight: 600;">
                    Generate QR Code
                </a>
            </p>
        </div>
        @endif

        <!-- Tombol Edit -->
        <div style="margin-top: 20px; border-top: 1px solid #f0e0e0; padding-top: 20px;">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
        </div>
    </div>

    <!-- RIGHT: Informasi Detail -->
    <div>
        <div class="table-container">
            <h3 style="color: #cc0000; margin-bottom: 20px; border-bottom: 2px solid #f0e0e0; padding-bottom: 10px;">
                <i class="fas fa-info-circle"></i> Informasi Detail
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <!-- Nama Lengkap -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-user" style="color: #cc0000; width: 16px;"></i> Nama Lengkap
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->name }}</p>
                </div>

                <!-- Email -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-envelope" style="color: #cc0000; width: 16px;"></i> Email
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->email }}</p>
                </div>

                <!-- NIP -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-id-card" style="color: #cc0000; width: 16px;"></i> NIP
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->nip }}</p>
                </div>

                <!-- Kode Karyawan -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-qrcode" style="color: #cc0000; width: 16px;"></i> Kode Karyawan
                    </label>
                    <p style="font-weight: 600; color: #cc0000; margin-top: 3px; font-size: 15px;">{{ $user->kode_karyawan ?? '-' }}</p>
                </div>

                <!-- Jabatan -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-briefcase" style="color: #cc0000; width: 16px;"></i> Jabatan
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->jabatan ?? '-' }}</p>
                </div>

                <!-- No Telepon -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-phone" style="color: #cc0000; width: 16px;"></i> No. Telepon
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->no_telepon ?? '-' }}</p>
                </div>

                <!-- Unit Kerja -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-building" style="color: #cc0000; width: 16px;"></i> Unit Kerja
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->unit_kerja ?? '-' }}</p>
                </div>

                <!-- Lokasi Kerja -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-map-marker-alt" style="color: #cc0000; width: 16px;"></i> Lokasi Kerja
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->lokasi_kerja ?? '-' }}</p>
                </div>

                <!-- Member Sejak -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-calendar-plus" style="color: #cc0000; width: 16px;"></i> Member Sejak
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->created_at->format('d F Y') }}</p>
                </div>

                <!-- Terakhir Update -->
                <div style="padding: 12px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                        <i class="fas fa-clock" style="color: #cc0000; width: 16px;"></i> Terakhir Update
                    </label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 15px;">{{ $user->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <!-- Statistik Absensi (khusus karyawan) -->
        @if($user->role == 'karyawan')
        <div class="table-container" style="margin-top: 20px;">
            <h3 style="color: #cc0000; margin-bottom: 15px; border-bottom: 2px solid #f0e0e0; padding-bottom: 10px;">
                <i class="fas fa-chart-bar"></i> Statistik Absensi
            </h3>

            @php
            $totalAbsen = $user->absensis()->count();
            $hadir = $user->absensis()->where('status', 'hadir')->count();
            $izin = $user->absensis()->where('status', 'izin')->count();
            $sakit = $user->absensis()->where('status', 'sakit')->count();
            $alfa = $user->absensis()->where('status', 'alfa')->count();
            @endphp

            <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px;">
                <div style="text-align: center; padding: 12px; background: #f8f4f4; border-radius: 8px;">
                    <div style="font-size: 24px; font-weight: 700; color: #cc0000;">{{ $totalAbsen }}</div>
                    <div style="font-size: 12px; color: #666; font-weight: 600;">Total</div>
                </div>
                <div style="text-align: center; padding: 12px; background: #d4edda; border-radius: 8px; border-left: 3px solid #28a745;">
                    <div style="font-size: 24px; font-weight: 700; color: #155724;">{{ $hadir }}</div>
                    <div style="font-size: 12px; color: #155724; font-weight: 600;">Hadir</div>
                </div>
                <div style="text-align: center; padding: 12px; background: #fff3cd; border-radius: 8px; border-left: 3px solid #ffc107;">
                    <div style="font-size: 24px; font-weight: 700; color: #856404;">{{ $izin }}</div>
                    <div style="font-size: 12px; color: #856404; font-weight: 600;">Izin</div>
                </div>
                <div style="text-align: center; padding: 12px; background: #d1ecf1; border-radius: 8px; border-left: 3px solid #17a2b8;">
                    <div style="font-size: 24px; font-weight: 700; color: #0c5460;">{{ $sakit }}</div>
                    <div style="font-size: 12px; color: #0c5460; font-weight: 600;">Sakit</div>
                </div>
                <div style="text-align: center; padding: 12px; background: #f8d7da; border-radius: 8px; border-left: 3px solid #dc3545;">
                    <div style="font-size: 24px; font-weight: 700; color: #721c24;">{{ $alfa }}</div>
                    <div style="font-size: 12px; color: #721c24; font-weight: 600;">Alfa</div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function downloadQR() {
        const img = document.getElementById('qrCodeImage');
        if (!img) {
            alert('QR Code tidak ditemukan!');
            return;
        }

        // Ambil nama dari atribut data di gambar atau dari elemen lain
        const userName = document.querySelector('h3')?.innerText || 'User';
        const today = new Date().toISOString().split('T')[0];

        // Buat nama file yang aman
        const cleanName = userName.replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '');
        const filename = `QR_Code_${cleanName}_${today}.png`;

        // Buat link download
        const link = document.createElement('a');
        link.href = img.src;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endpush