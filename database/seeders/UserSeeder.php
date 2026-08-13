<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Admin J&T Express',
            'email' => 'admin@jnt.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nip' => 'ADM001',
            'kode_karyawan' => 'JNT A-000001',
            'jabatan' => 'Administrator',
            'unit_kerja' => 'Kantor Cabang',
            'lokasi_kerja' => 'Semarang',
            'no_telepon' => '081234567890',
            'is_active' => true,
        ]);
        $admin->generateQRCode();

        // Karyawan 1 - Kurir
        $kurir = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@jnt.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
            'nip' => 'KRY001',
            'kode_karyawan' => 'JNT K-000001',
            'jabatan' => 'Kurir',
            'unit_kerja' => 'Semarang',
            'lokasi_kerja' => 'J&T Semarang',
            'no_telepon' => '081234567891',
            'is_active' => true,
        ]);
        $kurir->generateQRCode();

        // Karyawan 2 - Sortir
        $sortir = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@jnt.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
            'nip' => 'KRY002',
            'kode_karyawan' => 'JNT S-000001',
            'jabatan' => 'Sortir',
            'unit_kerja' => 'Semarang',
            'lokasi_kerja' => 'J&T Semarang',
            'no_telepon' => '081234567892',
            'is_active' => true,
        ]);
        $sortir->generateQRCode();

        // Karyawan 3 - Supervisor
        $spv = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi@jnt.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
            'nip' => 'KRY003',
            'kode_karyawan' => 'JNT SPV-000001',
            'jabatan' => 'Supervisor',
            'unit_kerja' => 'Semarang',
            'lokasi_kerja' => 'J&T Semarang',
            'no_telepon' => '081234567893',
            'is_active' => true,
        ]);
        $spv->generateQRCode();

        // Karyawan 4 - Staff
        $staff = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@jnt.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
            'nip' => 'KRY004',
            'kode_karyawan' => 'JNT ST-000001',
            'jabatan' => 'Staff Operasional',
            'unit_kerja' => 'Semarang',
            'lokasi_kerja' => 'J&T Semarang',
            'no_telepon' => '081234567894',
            'is_active' => true,
        ]);
        $staff->generateQRCode();

        // Tambahkan karyawan tambahan untuk testing
        for ($i = 5; $i <= 10; $i++) {
            $user = User::create([
                'name' => "Karyawan {$i}",
                'email' => "karyawan{$i}@jnt.com",
                'password' => Hash::make('password123'),
                'role' => 'karyawan',
                'nip' => "KRY00{$i}",
                'kode_karyawan' => User::generateKodeKaryawan('Kurir'),
                'jabatan' => 'Kurir',
                'unit_kerja' => 'Semarang',
                'lokasi_kerja' => 'J&T Semarang',
                'no_telepon' => "08123456789{$i}",
                'is_active' => true,
            ]);
            $user->generateQRCode();
        }
    }
}
