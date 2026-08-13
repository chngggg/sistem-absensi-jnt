@extends('layouts.app')

@section('title', 'Dashboard - J&T Express Presensi System')

@section('header-title', 'Dashboard')
@section('header-subtitle', 'Ringkasan presensi hari ini')

@section('content')
<!-- ===== STATISTICS GRID ===== -->
<div class="stats-grid">
    <div class="stat-card" style="border-left-color: #cc0000;">
        <div class="stat-number" style="color: #cc0000;">{{ $totalKaryawan }}</div>
        <div class="stat-label">Total Karyawan Aktif</div>
    </div>

    <div class="stat-card" style="border-left-color: #28a745;">
        <div class="stat-number" style="color: #28a745;">{{ $karyawanHadir }}</div>
        <div class="stat-label">Hadir Hari Ini</div>
    </div>

    <div class="stat-card" style="border-left-color: #ffc107;">
        <div class="stat-number" style="color: #ffc107;">{{ $karyawanTerlambat }}</div>
        <div class="stat-label">Terlambat Hari Ini</div>
    </div>

    <div class="stat-card" style="border-left-color: #dc3545;">
        <div class="stat-number" style="color: #dc3545;">{{ $karyawanTidakHadir }}</div>
        <div class="stat-label">Tidak Hadir Hari Ini</div>
    </div>
</div>

<!-- ===== CHART & STATUS KEHADIRAN (BERSEMBELAHAN) ===== -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 20px;">
    <!-- LEFT: Chart Tren Kehadiran -->
    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #cc0000; margin: 0; font-size: 16px;">
                <i class="fas fa-chart-line"></i> Tren Kehadiran — 7 Hari Terakhir
            </h3>
            <a href="{{ route('absensi.index') }}" class="btn btn-primary" style="font-size: 12px; padding: 5px 15px;">
                <i class="fas fa-file-alt"></i> Lihat laporan
            </a>
        </div>
        <canvas id="chartAbsensi" height="80"></canvas>
    </div>

    <!-- RIGHT: Status Kehadiran Hari Ini (Lebih Kecil) -->
    @if(isset($statusHariIni) && $statusHariIni->count() > 0)
    <div class="table-container" style="display: flex; flex-direction: column;">
        <!-- Header dengan tombol Semua di kanan -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 2px solid #f0e0e0; padding-bottom: 8px;">
            <h3 style="color: #cc0000; margin: 0; font-size: 14px;">
                <i class="fas fa-chart-pie"></i> Status Hari Ini
            </h3>
            <a href="{{ route('absensi.index') }}" class="btn btn-primary" style="font-size: 11px; padding: 4px 12px;">
                <i class="fas fa-arrow-right"></i> Semua
            </a>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; flex: 1;">
            @foreach($statusHariIni as $status)
            <div style="text-align: center; padding: 10px 5px; background: #f8f4f4; border-radius: 6px; border-left: 3px solid 
                {{ $status->status == 'hadir' ? '#28a745' : ($status->status == 'izin' ? '#ffc107' : ($status->status == 'sakit' ? '#17a2b8' : '#dc3545')) }};">
                <div style="font-size: 20px; font-weight: 700; color: 
                    {{ $status->status == 'hadir' ? '#28a745' : ($status->status == 'izin' ? '#ffc107' : ($status->status == 'sakit' ? '#17a2b8' : '#dc3545')) }};">
                    {{ $status->total }}
                </div>
                <div style="font-size: 11px; color: #666; text-transform: capitalize; font-weight: 500;">
                    {{ $status->status }}
                </div>
            </div>
            @endforeach
        </div>

        <!-- Total Karyawan Hari Ini -->
        <div style="margin-top: 10px; padding: 8px; background: #f8f4f4; border-radius: 6px; text-align: center; font-size: 12px; color: #666;">
            <i class="fas fa-users" style="color: #cc0000;"></i>
            Total: <strong style="color: #cc0000;">{{ $statusHariIni->sum('total') }}</strong> karyawan
        </div>
    </div>
    @endif
</div>

<!-- ===== AKTIVITAS TERBARU ===== -->
@if(isset($aktivitasTerbaru) && $aktivitasTerbaru->count() > 0)
<div class="table-container" style="margin-top: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h3 style="color: #cc0000; margin: 0; font-size: 16px;">
            <i class="fas fa-clock" style="color: #cc0000;"></i> Aktivitas Terbaru
        </h3>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 35%;">
                        <i class="fas fa-user" style="color: #cc0000;"></i> Karyawan
                    </th>
                    <th style="width: 18%;">
                        <i class="fas fa-calendar-alt" style="color: #cc0000;"></i> Tanggal
                    </th>
                    <th style="width: 17%;">
                        <i class="fas fa-clock" style="color: #cc0000;"></i> Waktu
                    </th>
                    <th style="width: 15%;">
                        <i class="fas fa-info-circle" style="color: #cc0000;"></i> Status
                    </th>
                    <th style="width: 15%;">
                        <i class="fas fa-qrcode" style="color: #cc0000;"></i> Metode
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($aktivitasTerbaru as $aktivitas)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #cc0000; color: white; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 600;">
                                {{ strtoupper(substr($aktivitas->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight: 600; color: #333; font-size: 14px;">{{ $aktivitas->user->name }}</div>
                                <div style="font-size: 11px; color: #999;">{{ $aktivitas->user->kode_karyawan ?? $aktivitas->user->nip }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size: 13px; color: #666;">
                        {{ $aktivitas->tanggal->format('d/m/Y') }}
                    </td>
                    <td style="font-size: 13px; color: #666;">
                        @if($aktivitas->jam_masuk && !$aktivitas->jam_keluar)
                        <span style="color: #28a745;">
                            <i class="fas fa-sign-in-alt"></i> {{ date('H:i', strtotime($aktivitas->jam_masuk)) }}
                        </span>
                        @elseif($aktivitas->jam_masuk && $aktivitas->jam_keluar)
                        <span style="color: #dc3545;">
                            <i class="fas fa-sign-out-alt"></i> {{ date('H:i', strtotime($aktivitas->jam_keluar)) }}
                        </span>
                        @else
                        <span style="color: #999;">-</span>
                        @endif
                        <br>
                        <small style="color: #999;">{{ $aktivitas->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        @php
                        $statusClass = '';
                        $statusIcon = '';
                        $statusLabel = '';

                        if ($aktivitas->jam_masuk && !$aktivitas->jam_keluar) {
                        $statusClass = '#28a745';
                        $statusIcon = 'fa-sign-in-alt';
                        $statusLabel = 'MASUK';
                        } elseif ($aktivitas->jam_masuk && $aktivitas->jam_keluar) {
                        $statusClass = '#dc3545';
                        $statusIcon = 'fa-sign-out-alt';
                        $statusLabel = 'PULANG';
                        } elseif ($aktivitas->status == 'hadir') {
                        $statusClass = '#28a745';
                        $statusIcon = 'fa-check-circle';
                        $statusLabel = 'HADIR';
                        } elseif ($aktivitas->status == 'izin') {
                        $statusClass = '#ffc107';
                        $statusIcon = 'fa-pen';
                        $statusLabel = 'IZIN';
                        } elseif ($aktivitas->status == 'sakit') {
                        $statusClass = '#17a2b8';
                        $statusIcon = 'fa-ambulance';
                        $statusLabel = 'SAKIT';
                        } elseif ($aktivitas->status == 'alfa') {
                        $statusClass = '#dc3545';
                        $statusIcon = 'fa-times-circle';
                        $statusLabel = 'ALFA';
                        } else {
                        $statusClass = '#6c757d';
                        $statusIcon = 'fa-circle';
                        $statusLabel = 'UNKNOWN';
                        }
                        @endphp
                        <span style="background: {{ $statusClass }}; color: white; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; display: inline-block; white-space: nowrap;">
                            <i class="fas {{ $statusIcon }}" style="margin-right: 4px;"></i>
                            {{ $statusLabel }}
                        </span>
                        @if($aktivitas->validasi_radius === false && $aktivitas->status == 'alfa')
                        <br>
                        <small style="color: #dc3545; font-size: 10px;">
                            <i class="fas fa-exclamation-triangle"></i> Luar radius
                        </small>
                        @endif
                    </td>
                    <td>
                        @if($aktivitas->metode_absen)
                        <span style="background: #e9ecef; padding: 3px 10px; border-radius: 12px; font-size: 11px; color: #495057; display: inline-block;">
                            <i class="fas {{ $aktivitas->metode_absen == 'qr' ? 'fa-qrcode' : ($aktivitas->metode_absen == 'face' ? 'fa-user-check' : 'fa-pen') }}"></i>
                            {{ ucfirst($aktivitas->metode_absen) }}
                        </span>
                        @else
                        <span style="color: #999; font-size: 12px;">
                            <i class="fas fa-pen"></i> Manual
                        </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 15px; text-align: right;">
        <a href="{{ route('absensi.index') }}" style="color: #cc0000; text-decoration: none; font-weight: 600; font-size: 14px;">
            Buka data lengkap <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>
@else
<div class="table-container" style="margin-top: 20px;">
    <div style="text-align: center; padding: 30px; color: #999;">
        <i class="fas fa-clock" style="font-size: 40px; display: block; margin-bottom: 10px; color: #ddd;"></i>
        <p style="font-size: 16px;">Belum ada aktivitas presensi</p>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartAbsensi').getContext('2d');
    const chartData = @json($chartData);

    // Generate labels untuk 7 hari terakhir
    const days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    const today = new Date();
    const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    // Ambil data dari chartData atau default 0
    const labels = chartData.map(item => {
        const date = new Date(item.date);
        return dayNames[date.getDay()];
    });

    const hadirData = chartData.map(item => item.hadir || 0);
    const izinData = chartData.map(item => item.izin || 0);
    const sakitData = chartData.map(item => item.sakit || 0);
    const alfaData = chartData.map(item => item.alfa || 0);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels.length > 0 ? labels : days,
            datasets: [{
                    label: 'Hadir',
                    data: hadirData.length > 0 ? hadirData : [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: '#28a745',
                    borderWidth: 2,
                    borderRadius: 4,
                },
                {
                    label: 'Izin',
                    data: izinData.length > 0 ? izinData : [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                    borderColor: '#ffc107',
                    borderWidth: 2,
                    borderRadius: 4,
                },
                {
                    label: 'Sakit',
                    data: sakitData.length > 0 ? sakitData : [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: 'rgba(23, 162, 184, 0.7)',
                    borderColor: '#17a2b8',
                    borderWidth: 2,
                    borderRadius: 4,
                },
                {
                    label: 'Alfa',
                    data: alfaData.length > 0 ? alfaData : [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: 'rgba(220, 53, 69, 0.7)',
                    borderColor: '#dc3545',
                    borderWidth: 2,
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            weight: '600'
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
</script>
@endpush