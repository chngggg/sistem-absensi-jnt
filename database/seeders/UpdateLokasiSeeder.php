<?php

namespace Database\Seeders;

use App\Models\LokasiKerja;
use Illuminate\Database\Seeder;

class UpdateLokasiSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = LokasiKerja::first();

        if ($lokasi) {
            $lokasi->update([
                'radius_izin' => 500, // Ubah radius menjadi 500 meter
            ]);

            $this->command->info('✅ Radius izin berhasil diupdate!');
            $this->command->info('Radius baru: ' . $lokasi->radius_izin . ' meter');
        } else {
            $this->command->error('❌ Data lokasi kerja tidak ditemukan!');
        }
    }
}
