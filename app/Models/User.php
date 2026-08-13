<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip',
        'kode_karyawan',
        'qr_code',
        'jabatan',
        'unit_kerja',
        'lokasi_kerja',
        'foto',
        'no_telepon',
        'device_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function absensiHariIni()
    {
        return $this->hasOne(Absensi::class)->whereDate('tanggal', today());
    }

    // Generate Kode Karyawan otomatis
    public static function generateKodeKaryawan($jabatan)
    {
        $prefix = match ($jabatan) {
            'Administrator', 'Admin' => 'A',
            'Supervisor', 'SPV' => 'SPV',
            'Kurir' => 'K',
            'Sortir' => 'S',
            'Staff Operasional', 'Staff Administrasi' => 'ST',
            default => 'K',
        };

        $last = self::where('kode_karyawan', 'LIKE', "JNT {$prefix}-%")
            ->orderBy('kode_karyawan', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->kode_karyawan, -6);
            $newNumber = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '000001';
        }

        return "JNT {$prefix}-{$newNumber}";
    }

    // Generate QR Code
    public function generateQRCode()
    {
        try {
            // Data untuk QR Code
            $data = json_encode([
                'id' => $this->id,
                'nama' => $this->name,
                'kode' => $this->kode_karyawan,
                'jabatan' => $this->jabatan,
                'nip' => $this->nip,
                'email' => $this->email,
            ]);

            // Buat folder jika belum ada
            Storage::disk('public')->makeDirectory('qr_codes');

            // Hapus QR lama jika ada
            if ($this->qr_code && Storage::disk('public')->exists($this->qr_code)) {
                Storage::disk('public')->delete($this->qr_code);
            }

            // Generate nama file
            $filename = 'qr_' . $this->id . '_' . time() . '.png';
            $path = storage_path('app/public/qr_codes/' . $filename);

            // Pastikan folder ada
            if (!is_dir(storage_path('app/public/qr_codes'))) {
                mkdir(storage_path('app/public/qr_codes'), 0755, true);
            }

            // Generate QR Code
            \QrCode::size(300)
                ->format('png')
                ->errorCorrection('H')
                ->generate($data, $path);

            // Simpan path ke database
            $this->qr_code = 'qr_codes/' . $filename;
            $this->save();

            Log::info('QR Code berhasil di-generate untuk: ' . $this->name);

            return $this->qr_code;
        } catch (\Exception $e) {
            Log::error('QR Code generation failed: ' . $e->getMessage());
            return null;
        }
    }

    // Regenerate QR Code (force)
    public function regenerateQRCode()
    {
        return $this->generateQRCode();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function getQrCodeUrlAttribute()
    {
        if ($this->qr_code) {
            return asset('storage/' . $this->qr_code);
        }
        return null;
    }
}
