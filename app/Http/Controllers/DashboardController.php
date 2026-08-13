<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total karyawan aktif
        $totalKaryawan = User::where('role', 'karyawan')->where('is_active', true)->count();

        // Absensi hari ini
        $absensiHariIni = Absensi::whereDate('tanggal', today())->count();

        // Karyawan hadir hari ini
        $karyawanHadir = Absensi::whereDate('tanggal', today())
            ->where('status', 'hadir')
            ->count();

        // Karyawan terlambat (jam masuk > 08:00)
        $karyawanTerlambat = Absensi::whereDate('tanggal', today())
            ->where('jam_masuk', '>', '08:00:00')
            ->count();

        // Karyawan tidak hadir (alfa)
        $karyawanTidakHadir = Absensi::whereDate('tanggal', today())
            ->where('status', 'alfa')
            ->count();

        // Karyawan izin hari ini
        $karyawanIzin = Absensi::whereDate('tanggal', today())
            ->where('status', 'izin')
            ->count();

        // Karyawan sakit hari ini
        $karyawanSakit = Absensi::whereDate('tanggal', today())
            ->where('status', 'sakit')
            ->count();

        // Persentase kehadiran
        $persentase = $totalKaryawan > 0
            ? round(($karyawanHadir / $totalKaryawan) * 100, 2)
            : 0;

        // Data chart 7 hari terakhir
        $chartData = Absensi::select(
            DB::raw('DATE(tanggal) as date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir'),
            DB::raw('SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin'),
            DB::raw('SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as sakit'),
            DB::raw('SUM(CASE WHEN status = "alfa" THEN 1 ELSE 0 END) as alfa')
        )
            ->where('tanggal', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Data status kehadiran hari ini
        $statusHariIni = Absensi::whereDate('tanggal', today())
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        // Aktivitas terbaru (10 data terakhir dengan relasi user)
        $aktivitasTerbaru = Absensi::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalKaryawan',
            'absensiHariIni',
            'karyawanHadir',
            'karyawanTerlambat',
            'karyawanTidakHadir',
            'karyawanIzin',
            'karyawanSakit',
            'persentase',
            'chartData',
            'statusHariIni',
            'aktivitasTerbaru'
        ));
    }
}
