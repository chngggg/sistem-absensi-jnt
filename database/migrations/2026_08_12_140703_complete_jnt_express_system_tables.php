<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ===== UPDATE TABEL USERS =====
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'kode_karyawan')) {
                $table->string('kode_karyawan')->unique()->nullable()->after('nip');
            }

            if (!Schema::hasColumn('users', 'qr_code')) {
                $table->string('qr_code')->nullable()->after('kode_karyawan');
            }

            if (!Schema::hasColumn('users', 'unit_kerja')) {
                $table->string('unit_kerja')->nullable()->after('jabatan');
            }

            if (!Schema::hasColumn('users', 'lokasi_kerja')) {
                $table->string('lokasi_kerja')->nullable()->after('unit_kerja');
            }

            if (!Schema::hasColumn('users', 'device_id')) {
                $table->string('device_id')->nullable()->after('no_telepon');
            }

            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('device_id');
            }
        });

        // ===== UPDATE TABEL ABSENSIS =====
        Schema::table('absensis', function (Blueprint $table) {

            if (!Schema::hasColumn('absensis', 'validasi_radius')) {
                $table->boolean('validasi_radius')
                    ->default(false)
                    ->after('longitude_keluar');
            }

            if (!Schema::hasColumn('absensis', 'jarak_masuk')) {
                $table->decimal('jarak_masuk', 10, 2)
                    ->nullable()
                    ->after('validasi_radius');
            }

            if (!Schema::hasColumn('absensis', 'jarak_keluar')) {
                $table->decimal('jarak_keluar', 10, 2)
                    ->nullable()
                    ->after('jarak_masuk');
            }

            if (!Schema::hasColumn('absensis', 'metode_absen')) {
                $table->enum('metode_absen', ['qr', 'manual', 'face'])
                    ->nullable()
                    ->after('jarak_keluar');
            }

            if (!Schema::hasColumn('absensis', 'scan_time')) {
                $table->timestamp('scan_time')
                    ->nullable()
                    ->after('metode_absen');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'kode_karyawan',
                'qr_code',
                'unit_kerja',
                'lokasi_kerja',
                'device_id',
                'is_active'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('absensis', function (Blueprint $table) {
            $columns = [
                'validasi_radius',
                'jarak_masuk',
                'jarak_keluar',
                'metode_absen',
                'scan_time'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('absensis', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
