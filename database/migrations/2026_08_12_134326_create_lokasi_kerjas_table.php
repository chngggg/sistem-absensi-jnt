<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lokasi_kerjas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('alamat');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->integer('radius_izin')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Lokasi kantor default
        DB::table('lokasi_kerjas')->insert([
            'nama_lokasi' => 'Kantor Cabang J&T Express',
            'alamat' => 'Terboyo Wetan, Kec. Genuk, Kota Semarang, Jawa Tengah 50112',
            'latitude' => -6.951348,
            'longitude' => 110.466649,
            'radius_izin' => 100,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi_kerjas');
    }
};
