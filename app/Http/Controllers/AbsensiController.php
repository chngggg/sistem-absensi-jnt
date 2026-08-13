<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with('user');

        // Filter berdasarkan tanggal
        if ($request->start_date) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        // Filter berdasarkan status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $absensis = $query->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->get();

        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        $karyawan = User::where('role', 'karyawan')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        return view('absensi.create', compact('karyawan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // Cek apakah sudah ada absensi untuk user di tanggal tersebut
        $exists = Absensi::where('user_id', $request->user_id)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Karyawan sudah absen pada tanggal ini!');
        }

        Absensi::create($request->all());

        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil ditambahkan!');
    }

    public function edit(Absensi $absensi)
    {
        $karyawan = User::where('role', 'karyawan')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        return view('absensi.edit', compact('absensi', 'karyawan'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $absensi->update($request->all());

        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil diupdate!');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil dihapus!');
    }

    // Export data absensi ke CSV/Excel
    public function export(Request $request)
    {
        $query = Absensi::with('user');

        if ($request->start_date) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $absensis = $query->orderBy('tanggal', 'desc')->get();

        // Buat CSV
        $filename = 'absensi_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://output', 'w');

        // Header CSV
        fputcsv($handle, ['No', 'Nama Karyawan', 'Kode Karyawan', 'Tanggal', 'Jam Masuk', 'Jam Keluar', 'Status', 'Keterangan']);

        foreach ($absensis as $index => $item) {
            fputcsv($handle, [
                $index + 1,
                $item->user->name,
                $item->user->kode_karyawan ?? $item->user->nip,
                $item->tanggal->format('d/m/Y'),
                $item->jam_masuk ? date('H:i', strtotime($item->jam_masuk)) : '-',
                $item->jam_keluar ? date('H:i', strtotime($item->jam_keluar)) : '-',
                ucfirst($item->status),
                $item->keterangan ?? '-'
            ]);
        }

        fclose($handle);

        return response()->stream(
            function () use ($absensis) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['No', 'Nama Karyawan', 'Kode Karyawan', 'Tanggal', 'Jam Masuk', 'Jam Keluar', 'Status', 'Keterangan']);
                foreach ($absensis as $index => $item) {
                    fputcsv($handle, [
                        $index + 1,
                        $item->user->name,
                        $item->user->kode_karyawan ?? $item->user->nip,
                        $item->tanggal->format('d/m/Y'),
                        $item->jam_masuk ? date('H:i', strtotime($item->jam_masuk)) : '-',
                        $item->jam_keluar ? date('H:i', strtotime($item->jam_keluar)) : '-',
                        ucfirst($item->status),
                        $item->keterangan ?? '-'
                    ]);
                }
                fclose($handle);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }
}
