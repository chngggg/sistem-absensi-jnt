<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Kolom untuk validasi radius
            $table->boolean('validasi_radius')->default(false)->after('longitude_keluar');

            // Kolom untuk jarak (dalam meter)
            $table->decimal('jarak_masuk', 10, 2)->nullable()->after('validasi_radius');
            $table->decimal('jarak_keluar', 10, 2)->nullable()->after('jarak_masuk');

            // Kolom untuk metode absen (qr/manual)
            $table->enum('metode_absen', ['qr', 'manual', 'face'])->nullable()->after('jarak_keluar');

            // Kolom untuk scan time
            $table->timestamp('scan_time')->nullable()->after('metode_absen');
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn([
                'validasi_radius',
                'jarak_masuk',
                'jarak_keluar',
                'metode_absen',
                'scan_time'
            ]);
        });
    }
};
