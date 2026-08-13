<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'karyawan');

        // Search berdasarkan nama, email, nip, atau kode karyawan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%")
                    ->orWhere('kode_karyawan', 'LIKE', "%{$search}%")
                    ->orWhere('jabatan', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasarkan jabatan
        if ($request->filled('jabatan')) {
            $query->where('jabatan', $request->jabatan);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'aktif' ? 1 : 0);
        }

        // Sorting
        $sort = $request->sort ?? 'name';
        $direction = $request->direction ?? 'asc';

        // Mapping sort yang valid
        $validSorts = ['name', 'jabatan', 'kode_karyawan', 'nip', 'created_at'];
        if (in_array($sort, $validSorts)) {
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('name', 'asc');
        }

        $karyawan = $query->get();

        // Ambil daftar jabatan unik untuk filter
        $jabatanList = User::where('role', 'karyawan')
            ->whereNotNull('jabatan')
            ->distinct()
            ->pluck('jabatan')
            ->sort();

        return view('karyawan.index', compact('karyawan', 'jabatanList'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nip' => 'required|unique:users,nip',
            'jabatan' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:15',
            'unit_kerja' => 'nullable|string|max:100',
            'lokasi_kerja' => 'nullable|string|max:100',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['password', 'foto']);
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'karyawan';
        $data['is_active'] = true;
        $data['kode_karyawan'] = User::generateKodeKaryawan($request->jabatan);

        // Upload foto
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('foto_profil', $filename, 'public');
            $data['foto'] = $path;
        }

        // Create user
        $user = User::create($data);

        // Generate QR Code
        if ($user) {
            Log::info('Membuat QR Code untuk: ' . $user->name);
            $user->generateQRCode();
            $user->refresh();
            Log::info('QR Code berhasil dibuat: ' . $user->qr_code);
        }

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan! QR Code telah digenerate.');
    }

    public function edit(User $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, User $karyawan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $karyawan->id,
            'nip' => 'required|unique:users,nip,' . $karyawan->id,
            'jabatan' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:15',
            'unit_kerja' => 'nullable|string|max:100',
            'lokasi_kerja' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['password', 'foto']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $dataChanged = false;

        if ($karyawan->jabatan != $request->jabatan) {
            $data['kode_karyawan'] = User::generateKodeKaryawan($request->jabatan);
            $dataChanged = true;
        }

        if ($request->hasFile('foto')) {
            if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
                Storage::disk('public')->delete($karyawan->foto);
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('foto_profil', $filename, 'public');
            $data['foto'] = $path;
        }

        $karyawan->update($data);

        $changedFields = ['name', 'jabatan', 'nip', 'kode_karyawan'];
        foreach ($changedFields as $field) {
            if ($karyawan->wasChanged($field)) {
                $dataChanged = true;
                break;
            }
        }

        if ($dataChanged) {
            Log::info('Regenerating QR Code untuk: ' . $karyawan->name);
            $karyawan->regenerateQRCode();
            $karyawan->refresh();
            Log::info('QR Code baru: ' . $karyawan->qr_code);
        }

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil diupdate! QR Code telah diperbarui.');
    }

    public function show(User $karyawan)
    {
        $absensiTerakhir = $karyawan->absensis()
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        $totalHadir = $karyawan->absensis()->where('status', 'hadir')->count();
        $totalIzin = $karyawan->absensis()->where('status', 'izin')->count();
        $totalSakit = $karyawan->absensis()->where('status', 'sakit')->count();

        $karyawan->refresh();

        return view('karyawan.show', compact(
            'karyawan',
            'absensiTerakhir',
            'totalHadir',
            'totalIzin',
            'totalSakit'
        ));
    }

    public function destroy(User $karyawan)
    {
        if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
            Storage::disk('public')->delete($karyawan->foto);
        }

        if ($karyawan->qr_code && Storage::disk('public')->exists($karyawan->qr_code)) {
            Storage::disk('public')->delete($karyawan->qr_code);
        }

        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus!');
    }

    public function regenerateQR($id)
    {
        $user = User::findOrFail($id);
        $user->regenerateQRCode();

        return back()->with('success', 'QR Code berhasil diregenerate!');
    }

    // Export data karyawan ke CSV
    public function export(Request $request)
    {
        $query = User::where('role', 'karyawan');

        // Terapkan filter yang sama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%")
                    ->orWhere('kode_karyawan', 'LIKE', "%{$search}%")
                    ->orWhere('jabatan', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('jabatan')) {
            $query->where('jabatan', $request->jabatan);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'aktif' ? 1 : 0);
        }

        $karyawan = $query->orderBy('name', 'asc')->get();

        $filename = 'data_karyawan_' . date('Y-m-d') . '.csv';

        return response()->stream(
            function () use ($karyawan) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['No', 'Kode Karyawan', 'NIP', 'Nama', 'Email', 'Jabatan', 'Unit Kerja', 'Lokasi Kerja', 'Telepon', 'Status']);

                foreach ($karyawan as $index => $item) {
                    fputcsv($handle, [
                        $index + 1,
                        $item->kode_karyawan ?? '-',
                        $item->nip,
                        $item->name,
                        $item->email,
                        $item->jabatan ?? '-',
                        $item->unit_kerja ?? '-',
                        $item->lokasi_kerja ?? '-',
                        $item->no_telepon ?? '-',
                        $item->is_active ? 'Aktif' : 'Non-Aktif'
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
