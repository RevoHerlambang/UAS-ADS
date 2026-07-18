<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Pemeriksaan - data vital sign dan pemeriksaan fisik oleh perawat.
     */
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('perawat_id')->constrained('perawats')->onUpdate('cascade')->onDelete('restrict');
            // Vital Signs
            $table->decimal('berat_badan', 5, 2)->nullable()->comment('kg');
            $table->decimal('tinggi_badan', 5, 2)->nullable()->comment('cm');
            $table->decimal('suhu_tubuh', 4, 1)->nullable()->comment('°C');
            $table->string('tekanan_darah', 10)->nullable()->comment('misal: 120/80');
            $table->integer('nadi')->nullable()->comment('x/menit');
            $table->integer('pernapasan')->nullable()->comment('x/menit');
            $table->integer('saturasi_oksigen')->nullable()->comment('%');
            $table->text('anamnesis')->nullable()->comment('Riwayat penyakit dan keluhan lengkap');
            $table->text('pemeriksaan_fisik')->nullable()->comment('Hasil pemeriksaan fisik');
            $table->text('catatan_perawat')->nullable();
            $table->timestamp('waktu_pemeriksaan');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
