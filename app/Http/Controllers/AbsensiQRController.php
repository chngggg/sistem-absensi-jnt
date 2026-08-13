<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use App\Models\LokasiKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AbsensiQRController extends Controller
{
    // Tampilkan halaman scan QR
    public function scan()
    {
        $lokasiKerja = LokasiKerja::where('is_active', true)->first();
        return view('absensi.scan', compact('lokasiKerja'));
    }

    // Proses absensi via QR - FLEKSIBEL (bisa scan QR siapa saja)
    public function proses(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'type' => 'required|in:masuk,keluar',
        ]);

        $user = Auth::user();

        // Cek QR data
        $qrData = json_decode($request->qr_data, true);
        if (!$qrData || !isset($qrData['id'])) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid!'
            ], 400);
        }

        // FLEKSIBEL: Tidak perlu validasi user == QR
        // Tapi kita ambil data user dari QR untuk dicatat siapa yang di-scan
        $targetUser = User::find($qrData['id']);
        if (!$targetUser) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan!'
            ], 404);
        }

        // Cek lokasi (validasi radius)
        $lokasiKerja = LokasiKerja::where('is_active', true)->first();
        $validasiRadius = false;
        $jarak = null;

        if ($lokasiKerja && $request->latitude && $request->longitude) {
            $jarak = LokasiKerja::hitungJarak(
                $lokasiKerja->latitude,
                $lokasiKerja->longitude,
                $request->latitude,
                $request->longitude
            );
            $validasiRadius = $jarak <= $lokasiKerja->radius_izin;
        }

        // Log untuk debugging
        Log::info('Absen QR - User: ' . $user->name . ' scan untuk: ' . $targetUser->name);
        Log::info('Validasi Radius: ' . ($validasiRadius ? 'Ya' : 'Tidak') . ' | Jarak: ' . ($jarak ?? 'N/A'));

        // Cek absensi target user hari ini
        $absensi = Absensi::where('user_id', $targetUser->id)
            ->whereDate('tanggal', today())
            ->first();

        if ($request->type == 'masuk') {
            // CEK: Jika sudah absen masuk, tolak
            if ($absensi && $absensi->jam_masuk) {
                return response()->json([
                    'success' => false,
                    'message' => $targetUser->name . ' sudah absen masuk hari ini pada pukul ' . date('H:i', strtotime($absensi->jam_masuk)) . '!'
                ], 400);
            }

            // Jika di luar radius, status ALFA dan tidak bisa lanjut
            if (!$validasiRadius) {
                // Buat absensi dengan status ALFA
                $data = [
                    'user_id' => $targetUser->id,
                    'tanggal' => today(),
                    'jam_masuk' => now()->format('H:i:s'),
                    'status' => 'alfa',
                    'latitude_masuk' => $request->latitude,
                    'longitude_masuk' => $request->longitude,
                    'validasi_radius' => false,
                    'jarak_masuk' => $jarak,
                    'metode_absen' => 'qr',
                    'keterangan' => 'Absen di luar radius yang ditentukan (Jarak: ' . round($jarak, 2) . ' meter)',
                ];

                $absensi = Absensi::create($data);

                return response()->json([
                    'success' => false,
                    'message' => ' ' . $targetUser->name . ' berada di luar radius! Status: ALPA',
                    'validasi_radius' => false,
                    'jarak' => $jarak ? round($jarak, 2) . ' meter' : null,
                    'status' => 'alfa'
                ], 403);
            }

            // Dalam radius - STATUS HADIR
            $data = [
                'user_id' => $targetUser->id,
                'tanggal' => today(),
                'jam_masuk' => now()->format('H:i:s'),
                'status' => 'hadir',
                'latitude_masuk' => $request->latitude,
                'longitude_masuk' => $request->longitude,
                'validasi_radius' => true,
                'jarak_masuk' => $jarak,
                'metode_absen' => 'qr',
                'keterangan' => null,
            ];

            $absensi = Absensi::create($data);

            return response()->json([
                'success' => true,
                'message' => ' ' . $targetUser->name . ' berhasil absen MASUK!',
                'data' => $absensi,
                'validasi_radius' => true,
                'jarak' => $jarak ? round($jarak, 2) . ' meter' : null,
            ]);
        } else { // KELUAR
            // CEK: Harus sudah absen masuk hari ini
            if (!$absensi) {
                return response()->json([
                    'success' => false,
                    'message' => $targetUser->name . ' belum absen masuk hari ini!'
                ], 400);
            }

            // CEK: Jika status ALFA (karena di luar radius), tidak boleh absen keluar
            if ($absensi->status == 'alfa') {
                return response()->json([
                    'success' => false,
                    'message' => ' ' . $targetUser->name . ' tidak bisa absen PULANG karena status ALFA (di luar radius)!'
                ], 403);
            }

            // CEK: Jika sudah absen PULANG
            if ($absensi->jam_keluar) {
                return response()->json([
                    'success' => false,
                    'message' => $targetUser->name . ' sudah absen PULANG hari ini pada pukul ' . date('H:i', strtotime($absensi->jam_keluar)) . '!'
                ], 400);
            }

            // Update absensi dengan jam keluar
            $absensi->update([
                'jam_keluar' => now()->format('H:i:s'),
                'latitude_keluar' => $request->latitude,
                'longitude_keluar' => $request->longitude,
                'jarak_keluar' => $jarak,
            ]);

            return response()->json([
                'success' => true,
                'message' => ' ' . $targetUser->name . ' berhasil absen PULANG!',
                'data' => $absensi,
            ]);
        }
    }

    // Generate QR untuk karyawan tertentu (admin)
    public function generate($id)
    {
        $user = User::findOrFail($id);
        $qrPath = $user->generateQRCode();

        return response()->json([
            'success' => true,
            'qr_url' => asset('storage/' . $qrPath),
        ]);
    }

    // Tampilkan QR code user
    public function showQR()
    {
        $user = Auth::user();
        if (!$user->qr_code) {
            $user->generateQRCode();
        }
        return view('profile.qr', compact('user'));
    }

    // Download QR Code
    public function downloadQR($id)
    {
        $user = User::findOrFail($id);

        if (!$user->qr_code) {
            return back()->with('error', 'QR Code belum tersedia!');
        }

        $path = storage_path('app/public/' . $user->qr_code);

        if (!file_exists($path)) {
            return back()->with('error', 'File QR Code tidak ditemukan!');
        }

        return response()->download($path, 'QR_' . $user->name . '_' . date('Y-m-d') . '.png');
    }
}
