@extends('layouts.app')

@section('title', 'Detail Karyawan - ' . $karyawan->name)

@section('header-title', 'Detail Karyawan')
@section('header-subtitle', 'Informasi lengkap karyawan ' . $karyawan->name)

@section('content')
<div style="display: grid; grid-template-columns: 300px 1fr; gap: 25px;">
    <!-- LEFT: Profile Card -->
    <div class="table-container" style="text-align: center;">
        <!-- Foto Profile -->
        <div style="position: relative; display: inline-block;">
            @if($karyawan->foto)
            <!-- DEBUG: Cek path foto -->
            <!-- Path: {{ $karyawan->foto }} -->
            <!-- URL: {{ asset('storage/' . $karyawan->foto) }} -->
            <img src="{{ asset('storage/' . $karyawan->foto) }}"
                alt="Foto {{ $karyawan->name }}"
                style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #cc0000;"
                onerror="this.onerror=null; this.src=''; this.alt='Foto tidak ditemukan';">
            @else
            <div style="width: 150px; height: 150px; border-radius: 50%; background: #cc0000; color: white; display: flex; align-items: center; justify-content: center; font-size: 50px; margin: 0 auto; border: 4px solid #ffd700;">
                {{ strtoupper(substr($karyawan->name, 0, 1)) }}
            </div>
            @endif
            <!-- Badge Role -->
            <div style="position: absolute; bottom: 5px; right: 5px; background: #ffd700; color: #cc0000; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                {{ $karyawan->role }}
            </div>
        </div>

        <!-- DEBUG: Tampilkan info foto -->
        <!-- @if($karyawan->foto)
        <div style="margin-top: 10px; padding: 8px; background: #f8f4f4; border-radius: 4px; font-size: 11px; color: #666;">
            <strong>Debug Foto:</strong><br>
            Path: {{ $karyawan->foto }}<br>
            URL: {{ asset('storage/' . $karyawan->foto) }}<br>
            File exists: {{ Storage::disk('public')->exists($karyawan->foto) ? '✅ Yes' : '❌ No' }}
        </div>
        @endif -->

        <!-- Nama & Jabatan -->
        <h3 style="margin-top: 15px; color: #cc0000; font-size: 22px;">{{ $karyawan->name }}</h3>
        <p style="color: #666; font-weight: 500;">{{ $karyawan->jabatan }}</p>

        <!-- Kode Karyawan & NIP -->
        <div style="margin-top: 10px; padding: 10px; background: #f8f4f4; border-radius: 8px;">
            <p style="color: #666; font-size: 13px; margin: 0;">
                <strong style="color: #cc0000;">Kode:</strong> {{ $karyawan->kode_karyawan ?? '-' }}
            </p>
            <p style="color: #666; font-size: 13px; margin: 5px 0 0 0;">
                <strong style="color: #cc0000;">NIP:</strong> {{ $karyawan->nip }}
            </p>
        </div>

        <!-- QR Code -->
        @if($karyawan->qr_code)
        <div style="margin-top: 15px; padding: 10px; background: white; border-radius: 8px; border: 1px solid #eee;">
            <p style="color: #666; font-size: 12px; margin-bottom: 10px;">
                <i class="fas fa-qrcode"></i> QR Code Karyawan
            </p>
            <img src="{{ asset('storage/' . $karyawan->qr_code) }}"
                alt="QR Code {{ $karyawan->name }}"
                style="width: 120px; height: 120px; margin: 0 auto; display: block;"
                onerror="this.style.display='none'; document.getElementById('qr-error').style.display='block';">

            <!-- Error handler jika QR tidak muncul -->
            <div id="qr-error" style="display: none; color: #dc3545; font-size: 12px; margin-top: 5px;">
                <i class="fas fa-exclamation-circle"></i> QR Code tidak ditemukan.
                <a href="{{ route('karyawan.regenerate-qr', $karyawan->id) }}" style="color: #cc0000; text-decoration: underline;">
                    Regenerate QR
                </a>
            </div>

            <button onclick="downloadQR('{{ asset('storage/' . $karyawan->qr_code) }}', '{{ $karyawan->name }}')"
                class="btn btn-primary" style="margin-top: 10px; width: 100%; font-size: 12px;">
                <i class="fas fa-download"></i> Download QR
            </button>
        </div>
        @else
        <div style="margin-top: 15px; padding: 15px; background: #fff3cd; border-radius: 8px; border: 1px solid #ffc107;">
            <p style="color: #856404; font-size: 13px;">
                <i class="fas fa-exclamation-triangle"></i> QR Code belum tersedia.
                <a href="{{ route('karyawan.regenerate-qr', $karyawan->id) }}" style="color: #cc0000; text-decoration: underline; font-weight: 600;">
                    Generate QR Code
                </a>
            </p>
        </div>
        @endif

        <!-- Action Buttons -->
        <div style="margin-top: 20px; border-top: 1px solid #f0e0e0; padding-top: 20px;">
            <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning" style="width: 100%; margin-bottom: 10px;">
                <i class="fas fa-edit"></i> Edit Karyawan
            </a>
            <a href="{{ route('karyawan.index') }}" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- RIGHT: Detail Information -->
    <div>
        <!-- Informasi Pribadi -->
        <div class="table-container">
            <h3 style="color: #cc0000; margin-bottom: 20px; border-bottom: 2px solid #f0e0e0; padding-bottom: 10px;">
                <i class="fas fa-user-circle"></i> Informasi Pribadi
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Nama Lengkap</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->name }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Email</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->email }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">NIP</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->nip }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Kode Karyawan</label>
                    <p style="font-weight: 600; color: #cc0000; margin-top: 3px; font-size: 16px;">{{ $karyawan->kode_karyawan ?? '-' }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Jabatan</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->jabatan }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">No. Telepon</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->no_telepon ?? '-' }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Unit Kerja</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->unit_kerja ?? '-' }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Lokasi Kerja</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->lokasi_kerja ?? '-' }}</p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Status</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">
                        <span style="background: {{ $karyawan->is_active ? '#28a745' : '#dc3545' }}; color: white; padding: 2px 12px; border-radius: 12px; font-size: 12px;">
                            {{ $karyawan->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </p>
                </div>

                <div style="padding: 10px; background: #faf6f6; border-radius: 8px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Bergabung Sejak</label>
                    <p style="font-weight: 600; color: #333; margin-top: 3px; font-size: 16px;">{{ $karyawan->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Statistik Absensi -->
        <div class="table-container" style="margin-top: 20px;">
            <h3 style="color: #cc0000; margin-bottom: 15px; border-bottom: 2px solid #f0e0e0; padding-bottom: 10px;">
                <i class="fas fa-chart-bar"></i> Statistik Absensi
            </h3>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                <div style="text-align: center; padding: 15px; background: #d4edda; border-radius: 8px; border-left: 4px solid #28a745;">
                    <div style="font-size: 28px; font-weight: 700; color: #155724;">{{ $totalHadir ?? 0 }}</div>
                    <div style="font-size: 13px; color: #155724; font-weight: 600;">Hadir</div>
                </div>

                <div style="text-align: center; padding: 15px; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107;">
                    <div style="font-size: 28px; font-weight: 700; color: #856404;">{{ $totalIzin ?? 0 }}</div>
                    <div style="font-size: 13px; color: #856404; font-weight: 600;">Izin</div>
                </div>

                <div style="text-align: center; padding: 15px; background: #d1ecf1; border-radius: 8px; border-left: 4px solid #17a2b8;">
                    <div style="font-size: 28px; font-weight: 700; color: #0c5460;">{{ $totalSakit ?? 0 }}</div>
                    <div style="font-size: 13px; color: #0c5460; font-weight: 600;">Sakit</div>
                </div>

                <div style="text-align: center; padding: 15px; background: #f8d7da; border-radius: 8px; border-left: 4px solid #dc3545;">
                    <div style="font-size: 28px; font-weight: 700; color: #721c24;">{{ $karyawan->absensis()->where('status', 'alfa')->count() ?? 0 }}</div>
                    <div style="font-size: 13px; color: #721c24; font-weight: 600;">Alfa</div>
                </div>
            </div>

            <!-- Total Absensi -->
            <div style="margin-top: 15px; padding: 15px; background: #f8f4f4; border-radius: 8px; text-align: center;">
                <span style="color: #666;">Total Absensi: </span>
                <strong style="color: #cc0000; font-size: 18px;">
                    {{ $karyawan->absensis()->count() }}
                </strong>
                <span style="color: #666;"> kali</span>
            </div>
        </div>

        <!-- Riwayat Absensi Terakhir -->
        <div class="table-container" style="margin-top: 20px;">
            <h3 style="color: #cc0000; margin-bottom: 15px; border-bottom: 2px solid #f0e0e0; padding-bottom: 10px;">
                <i class="fas fa-clock"></i> Riwayat Absensi Terakhir
            </h3>

            @if(isset($absensiTerakhir) && $absensiTerakhir->count() > 0)
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 20%;">Tanggal</th>
                            <th style="width: 20%;">Jam Masuk</th>
                            <th style="width: 20%;">Jam Keluar</th>
                            <th style="width: 15%;">Status</th>
                            <th style="width: 25%;">Metode</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absensiTerakhir as $absen)
                        <tr>
                            <td>{{ $absen->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $absen->jam_masuk ? date('H:i', strtotime($absen->jam_masuk)) : '-' }}</td>
                            <td>{{ $absen->jam_keluar ? date('H:i', strtotime($absen->jam_keluar)) : '-' }}</td>
                            <td>
                                <span style="background: {{ $absen->status == 'hadir' ? '#28a745' : ($absen->status == 'izin' ? '#ffc107' : ($absen->status == 'sakit' ? '#17a2b8' : '#dc3545')) }}; 
                                             color: white; 
                                             padding: 4px 12px; 
                                             border-radius: 12px; 
                                             font-size: 12px; 
                                             text-transform: capitalize;
                                             display: inline-block;
                                             font-weight: 600;">
                                    {{ $absen->status }}
                                </span>
                            </td>
                            <td>
                                @if($absen->metode_absen)
                                <span style="background: #e9ecef; padding: 3px 10px; border-radius: 12px; font-size: 11px; color: #495057;">
                                    <i class="fas {{ $absen->metode_absen == 'qr' ? 'fa-qrcode' : ($absen->metode_absen == 'face' ? 'fa-user-check' : 'fa-pen') }}"></i>
                                    {{ ucfirst($absen->metode_absen) }}
                                </span>
                                @else
                                <span style="color: #999; font-size: 12px;">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div style="text-align: center; padding: 30px; color: #999;">
                <i class="fas fa-info-circle" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                <p style="font-size: 16px;">Belum ada riwayat absensi</p>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    function downloadQR(url, name) {
        const link = document.createElement('a');
        link.href = url;
        link.download = `QR_${name}_${Date.now()}.png`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endpush
@endsection