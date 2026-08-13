@extends('layouts.app')

@section('title', 'Scan QR Code - J&T Express Presensi')

@section('header-title', 'Scan QR Code')
@section('header-subtitle', 'Lakukan presensi dengan scan QR Code')
@php
$lokasiKerja = \App\Models\LokasiKerja::where('is_active', true)->first();
@endphp
@section('content')
<div class="table-container" style="max-width: 550px; margin: 0 auto;">
    <!-- Info User -->
    <div style="background: #f8f4f4; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: #cc0000; color: white; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <div style="font-weight: 600; color: #333; font-size: 16px;">{{ auth()->user()->name }}</div>
            <div style="font-size: 13px; color: #666;">
                <span style="background: #ffd700; color: #cc0000; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                    {{ auth()->user()->kode_karyawan ?? auth()->user()->nip }}
                </span>
                <span style="margin-left: 8px;">{{ auth()->user()->jabatan }}</span>
            </div>
        </div>
    </div>

    <!-- Status Absensi Hari Ini -->
    @php
    $absensiHariIni = auth()->user()->absensiHariIni;
    @endphp

    @if($absensiHariIni)
    <div style="background: {{ $absensiHariIni->jam_masuk ? '#d4edda' : '#fff3cd' }}; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; border-left: 4px solid {{ $absensiHariIni->jam_masuk ? '#28a745' : '#ffc107' }};">
        <p style="margin: 0; font-weight: 600; color: {{ $absensiHariIni->jam_masuk ? '#155724' : '#856404' }};">
            <i class="fas {{ $absensiHariIni->jam_masuk ? 'fa-check-circle' : 'fa-clock' }}"></i>
            @if($absensiHariIni->jam_masuk)
            Sudah absen masuk pukul {{ date('H:i', strtotime($absensiHariIni->jam_masuk)) }}
            @if($absensiHariIni->jam_keluar)
            - Sudah pulang pukul {{ date('H:i', strtotime($absensiHariIni->jam_keluar)) }}
            @endif
            @else
            Belum absen masuk hari ini
            @endif
        </p>
    </div>
    @endif

    <!-- Scanner -->
    <div style="background: #f8f4f4; padding: 20px; border-radius: 8px; text-align: center;">
        <h3 style="color: #cc0000; margin-bottom: 15px; font-size: 18px;">
            <i class="fas fa-qrcode"></i> Arahkan ke QR Code
        </h3>

        <div id="reader" style="width: 100%; max-width: 400px; margin: 0 auto; background: #000; border-radius: 8px; overflow: hidden; min-height: 300px;"></div>

        <!-- Status Kamera -->
        <div id="camera-status" style="margin-top: 10px; font-size: 13px; color: #666;">
            <span id="camera-status-text"><i class="fas fa-spinner fa-spin"></i> Mengaktifkan kamera...</span>
        </div>
    </div>

    <!-- Result -->
    <div id="result" style="margin-top: 20px;"></div>

    <!-- Location Info -->
    <div style="margin-top: 15px; padding: 14px 18px; background: #f8f4f4; border-radius: 8px; font-size: 13px; border-left: 3px solid #cc0000; display: none;" id="location-info">
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-map-marker-alt" style="color: #cc0000; width: 18px; font-size: 14px;"></i>
                <div>
                    <div style="font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: 0.5px;">Lokasi</div>
                    <span id="location-status" style="font-weight: 600; color: #ffc107; font-size: 13px;">
                        <i class="fas fa-spinner fa-spin"></i> Mendeteksi...
                    </span>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-route" style="color: #cc0000; width: 18px; font-size: 14px;"></i>
                <div>
                    <div style="font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: 0.5px;">Jarak</div>
                    <span id="jarak-status" style="font-weight: 700; color: #666; font-size: 13px;">-</span>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-radio" style="color: #cc0000; width: 18px; font-size: 14px;"></i>
                <div>
                    <div style="font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: 0.5px;">Radius Izin</div>
                    <span id="radius-status" style="font-weight: 700; color: #666; font-size: 13px;">-</span>
                </div>
            </div>
        </div>
        <div id="jarak-detail" style="display: none; margin-top: 8px; padding-top: 8px; border-top: 1px dashed #e0e0e0; font-size: 12px; color: #999;">
            <i class="fas fa-info-circle"></i>
            <span id="jarak-info-text"></span>
        </div>
    </div>

    <!-- Tombol Bantuan -->
    <div style="margin-top: 15px; text-align: center;">
        <button onclick="startScanner()" class="btn btn-primary" style="margin: 5px;">
            <i class="fas fa-camera"></i> Mulai Scan
        </button>
        <button onclick="location.reload()" class="btn btn-warning" style="margin: 5px;">
            <i class="fas fa-sync"></i> Refresh
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============================================
        // DATA LOKASI DARI SERVER (AMAN)
        // ============================================
        const lokasiKantor = @json($lokasiKerja ?? null);

        // Default jika data tidak ada
        const defaultLokasi = {
            latitude: -6.951348,
            longitude: 110.466649,
            radius_izin: 500
        };

        const configLokasi = lokasiKantor ? {
            latitude: parseFloat(lokasiKantor.latitude),
            longitude: parseFloat(lokasiKantor.longitude),
            radius: parseInt(lokasiKantor.radius_izin) || 500
        } : defaultLokasi;

        console.log('Lokasi Kantor:', configLokasi);

        // ============================================
        // VARIABEL GLOBAL
        // ============================================
        let latitude = null;
        let longitude = null;
        let html5QrCode = null;
        let isScanning = false;

        // ============================================
        // FUNGSI HITUNG JARAK
        // ============================================
        function hitungJarak(lat1, lon1, lat2, lon2) {
            const R = 6371000; // meter
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }

        // ============================================
        // UPDATE LOCATION INFO
        // ============================================
        function updateLocationInfo(lat, lng) {
            if (!lat || !lng) return;

            const jarak = hitungJarak(configLokasi.latitude, configLokasi.longitude, lat, lng);
            const dalamRadius = jarak <= configLokasi.radius;

            // Update jarak
            const jarakStatus = document.getElementById('jarak-status');
            if (jarakStatus) {
                jarakStatus.innerHTML = `<span style="color: ${dalamRadius ? '#28a745' : '#dc3545'};">${jarak.toFixed(0)} meter</span>`;
            }

            // Update radius
            const radiusStatus = document.getElementById('radius-status');
            if (radiusStatus) {
                radiusStatus.innerHTML = `<span style="color: ${dalamRadius ? '#28a745' : '#dc3545'};">${configLokasi.radius} meter</span>`;
            }

            // Update detail
            const jarakDetail = document.getElementById('jarak-detail');
            const jarakInfoText = document.getElementById('jarak-info-text');
            if (jarakDetail && jarakInfoText) {
                jarakDetail.style.display = 'block';
                if (dalamRadius) {
                    const sisa = (configLokasi.radius - jarak).toFixed(0);
                    jarakInfoText.innerHTML = `
                        <span style="color: #28a745;">
                            <i class="fas fa-check-circle"></i> 
                            Dalam radius (${sisa} meter dari batas)
                        </span>
                    `;
                } else {
                    const selisih = (jarak - configLokasi.radius).toFixed(0);
                    jarakInfoText.innerHTML = `
                        <span style="color: #dc3545;">
                            <i class="fas fa-exclamation-triangle"></i> 
                            ${selisih} meter di luar radius
                        </span>
                    `;
                }
            }
        }

        // ============================================
        // GET LOCATION
        // ============================================
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        latitude = position.coords.latitude;
                        longitude = position.coords.longitude;

                        const statusEl = document.getElementById('location-status');
                        if (statusEl) {
                            statusEl.innerHTML = '<span style="color: #28a745;"><i class="fas fa-check-circle"></i> Terdeteksi</span>';
                        }

                        const infoEl = document.getElementById('location-info');
                        if (infoEl) {
                            infoEl.style.display = 'block';
                        }

                        updateLocationInfo(latitude, longitude);
                    },
                    (error) => {
                        console.warn('Location error:', error.message);
                        const statusEl = document.getElementById('location-status');
                        if (statusEl) {
                            statusEl.innerHTML = '<span style="color: #dc3545;"><i class="fas fa-times-circle"></i> Izin ditolak</span>';
                        }
                        const infoEl = document.getElementById('location-info');
                        if (infoEl) {
                            infoEl.style.display = 'block';
                        }
                    }
                );
            } else {
                const statusEl = document.getElementById('location-status');
                if (statusEl) {
                    statusEl.innerHTML = '<span style="color: #dc3545;"><i class="fas fa-times-circle"></i> Tidak support</span>';
                }
                const infoEl = document.getElementById('location-info');
                if (infoEl) {
                    infoEl.style.display = 'block';
                }
            }
        }

        // ============================================
        // SCAN QR CODE
        // ============================================
        function onScanSuccess(decodedText, decodedResult) {
            if (isScanning) {
                isScanning = false;
                if (html5QrCode) {
                    html5QrCode.stop().then(() => {
                        showResult(decodedText);
                    }).catch(err => {
                        console.error(err);
                        isScanning = true;
                    });
                }
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function showResult(decodedText) {
            const resultEl = document.getElementById('result');
            if (!resultEl) return;

            window.scannedQrData = decodedText;

            let userInfo = '';
            try {
                const qrData = JSON.parse(decodedText);
                if (qrData.nama) {
                    userInfo = `
                        <div style="margin: 8px 0; padding: 10px; background: rgba(255,255,255,0.85); border-radius: 6px; text-align: left;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4px 15px; font-size: 13px;">
                                <span style="color: #666;">Nama</span>
                                <span style="font-weight: 600; color: #333;">${escapeHtml(qrData.nama)}</span>
                                <span style="color: #666;">Kode</span>
                                <span style="font-weight: 600; color: #333;">${escapeHtml(qrData.kode || '-')}</span>
                                <span style="color: #666;">Jabatan</span>
                                <span style="font-weight: 600; color: #333;">${escapeHtml(qrData.jabatan || '-')}</span>
                            </div>
                        </div>
                    `;
                }
            } catch (e) {
                userInfo = `<div style="margin: 5px 0; color: #999; font-size: 12px;">${escapeHtml(decodedText)}</div>`;
            }

            resultEl.innerHTML = `
                <div style="background: #d4edda; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #c3e6cb;">
                    <p style="color: #155724; font-weight: 600; font-size: 16px; margin-bottom: 12px;">
                        <i class="fas fa-check-circle" style="color: #28a745;"></i>
                        QR Code terdeteksi
                    </p>
                    ${userInfo}
                    <p style="margin: 12px 0 8px 0; color: #555; font-size: 13px;">
                        Pilih jenis presensi:
                    </p>
                    <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        <button type="button" id="btn-absen-masuk" class="btn btn-success" style="padding: 10px 25px;">
                            <i class="fas fa-sign-in-alt"></i> Absen Masuk
                        </button>
                        <button type="button" id="btn-absen-keluar" class="btn btn-danger" style="padding: 10px 25px;">
                            <i class="fas fa-sign-out-alt"></i> Absen Keluar
                        </button>
                    </div>
                    <button type="button" id="btn-scan-ulang" class="btn btn-warning" style="margin-top: 15px;">
                        <i class="fas fa-redo"></i> Scan Ulang
                    </button>
                </div>
            `;

            document.getElementById('btn-absen-masuk')?.addEventListener('click', function() {
                prosesAbsen(window.scannedQrData, 'masuk');
            });
            document.getElementById('btn-absen-keluar')?.addEventListener('click', function() {
                prosesAbsen(window.scannedQrData, 'keluar');
            });
            document.getElementById('btn-scan-ulang')?.addEventListener('click', function() {
                startScanner();
            });
        }

        function onScanError(errorMessage) {}

        function startScanner() {
            const resultEl = document.getElementById('result');
            if (resultEl) resultEl.innerHTML = '';

            const statusEl = document.getElementById('camera-status-text');
            if (statusEl) {
                statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengaktifkan kamera...';
            }

            if (html5QrCode) {
                html5QrCode.stop().then(() => startScanning()).catch(() => startScanning());
            } else {
                startScanning();
            }
        }

        function startScanning() {
            const readerEl = document.getElementById('reader');
            if (!readerEl) return;

            try {
                html5QrCode = new Html5Qrcode("reader");
                const config = {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    },
                    aspectRatio: 1.0
                };

                html5QrCode.start({
                        facingMode: "environment"
                    },
                    config,
                    onScanSuccess,
                    onScanError
                ).then(() => {
                    isScanning = true;
                    const statusEl = document.getElementById('camera-status-text');
                    if (statusEl) {
                        statusEl.innerHTML = '<span style="color: #28a745;"><i class="fas fa-check-circle"></i> Kamera aktif, arahkan ke QR Code</span>';
                    }
                }).catch(err => {
                    console.error('Unable to start scanning', err);
                    const statusEl = document.getElementById('camera-status-text');
                    if (statusEl) {
                        statusEl.innerHTML = '<span style="color: #dc3545;"><i class="fas fa-exclamation-circle"></i> Gagal akses kamera</span>';
                    }
                    const resultEl = document.getElementById('result');
                    if (resultEl) {
                        resultEl.innerHTML = `
                            <div style="background: #f8d7da; padding: 15px; border-radius: 8px;">
                                <p style="color: #721c24; margin: 0;">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    ${err.message.includes('Permission') ? 'Izin kamera ditolak. Silakan izinkan akses kamera di browser Anda.' : 'Gagal mengakses kamera. Pastikan kamera tersedia.'}
                                </p>
                            </div>
                        `;
                    }
                });
            } catch (error) {
                console.error('Error starting scanner:', error);
            }
        }

        // ============================================
        // PROSES ABSEN
        // ============================================
        function prosesAbsen(qrData, type) {
            const data = {
                qr_data: qrData,
                type: type,
                latitude: latitude,
                longitude: longitude,
            };

            const resultEl = document.getElementById('result');
            if (resultEl) {
                resultEl.innerHTML = `
                    <div style="background: #fff3cd; padding: 15px; border-radius: 8px; text-align: center;">
                        <p style="color: #856404; margin: 0;">
                            <i class="fas fa-spinner fa-spin"></i> Memproses absen ${type == 'masuk' ? 'masuk' : 'keluar'}...
                        </p>
                    </div>
                `;
            }

            fetch('{{ route("absensi.qr.proses") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(data)
                })
                .then(async response => {
                    const text = await response.text();
                    console.log('Response:', text);
                    if (!response.ok) {
                        throw new Error(text);
                    }
                    try {
                        return JSON.parse(text);
                    } catch (error) {
                        throw new Error('Response dari server bukan JSON');
                    }
                })
                .then(data => {
                    if (resultEl) {
                        if (data.success) {
                            let radiusHtml = '';
                            if (data.validasi_radius !== undefined) {
                                radiusHtml = `
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px 15px; margin: 8px 0; padding: 10px; background: rgba(255,255,255,0.5); border-radius: 6px; text-align: left; font-size: 13px;">
                                    <span style="color: #666;">Validasi Radius</span>
                                    <span style="font-weight: 600; color: ${data.validasi_radius ? '#28a745' : '#dc3545'};">${data.validasi_radius ? 'Dalam radius' : 'Di luar radius'}</span>
                                    <span style="color: #666;">Jarak</span>
                                    <span style="font-weight: 600; color: #333;">${data.jarak || '-'}</span>
                                    ${data.waktu ? `<span style="color: #666;">Waktu</span><span style="font-weight: 600; color: #333;">${data.waktu} WIB</span>` : ''}
                                </div>
                            `;
                            }

                            resultEl.innerHTML = `
                            <div style="background: #d4edda; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #c3e6cb;">
                                <p style="color: #155724; font-size: 18px; font-weight: 600; margin: 0;">
                                    <i class="fas fa-check-circle" style="color: #28a745;"></i> ${data.message}
                                </p>
                                ${radiusHtml}
                                <button onclick="location.reload()" class="btn btn-primary" style="margin-top: 15px;">
                                    <i class="fas fa-sync"></i> Scan Lagi
                                </button>
                            </div>
                        `;
                        } else {
                            let statusInfo = '';
                            let jarakInfo = '';

                            if (data.status === 'alfa') {
                                statusInfo = `
                                <p style="color: #721c24; font-size: 14px; margin-top: 8px;">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    Status: ALFA - Tidak dapat melakukan absen pulang
                                </p>
                            `;
                            }

                            if (data.jarak_angka && data.radius_izin) {
                                const selisih = Math.round(data.jarak_angka - data.radius_izin);
                                jarakInfo = `
                                <div style="margin-top: 8px; padding: 8px; background: rgba(255,255,255,0.5); border-radius: 6px; font-size: 13px;">
                                    <p style="margin: 2px 0; color: #721c24;">
                                        <i class="fas fa-ruler"></i> 
                                        Jarak Anda: ${data.jarak} (Radius izin: ${data.radius_izin} meter)
                                    </p>
                                    <p style="margin: 2px 0; color: #721c24;">
                                        <i class="fas fa-info-circle"></i> 
                                        Anda berada ${selisih} meter di luar radius
                                    </p>
                                </div>
                            `;
                            }

                            resultEl.innerHTML = `
                            <div style="background: #f8d7da; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #f5c6cb;">
                                <p style="color: #721c24; font-weight: 600; margin: 0;">
                                    <i class="fas fa-exclamation-circle"></i> ${data.message}
                                </p>
                                ${statusInfo}
                                ${jarakInfo}
                                <button onclick="startScanner()" class="btn btn-primary" style="margin-top: 15px;">
                                    <i class="fas fa-redo"></i> Coba Lagi
                                </button>
                            </div>
                        `;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (resultEl) {
                        let errorMsg = error.message;
                        try {
                            const parsed = JSON.parse(error.message);
                            if (parsed.message) errorMsg = parsed.message;
                        } catch (e) {}

                        resultEl.innerHTML = `
                        <div style="background: #f8d7da; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #f5c6cb;">
                            <p style="color: #721c24; font-weight: 600; margin-bottom: 10px;">
                                <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan
                            </p>
                            <p style="color: #721c24; font-size: 13px; word-break: break-word;">
                                ${escapeHtml(errorMsg)}
                            </p>
                            <button onclick="startScanner()" class="btn btn-primary" style="margin-top: 10px;">
                                <i class="fas fa-redo"></i> Coba Lagi
                            </button>
                        </div>
                    `;
                    }
                });
        }

        // ============================================
        // INISIALISASI
        // ============================================
        getLocation();
        setTimeout(startScanner, 1000);

        // Expose fungsi ke global
        window.startScanner = startScanner;
        window.prosesAbsen = prosesAbsen;
    });
</script>
@endpush