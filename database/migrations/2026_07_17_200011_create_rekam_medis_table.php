<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Rekam Medis - catatan medis dokter per kunjungan.
     */
    public function up(): void
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->unique()->constrained('pendaftarans')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('pasien_id')->constrained('pasiens')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('dokter_id')->constrained('dokters')->onUpdate('cascade')->onDelete('restrict');
            $table->text('subjektif')->nullable()->comment('S: Keluhan subjektif pasien (SOAP)');
            $table->text('objektif')->nullable()->comment('O: Temuan objektif pemeriksaan (SOAP)');
            $table->text('asesmen')->nullable()->comment('A: Penilaian / diagnosis (SOAP)');
            $table->text('perencanaan')->nullable()->comment('P: Rencana tindakan (SOAP)');
            $table->text('catatan_dokter')->nullable();
            $table->enum('status', ['Draft', 'Final'])->default('Draft');
            $table->timestamp('waktu_konsultasi');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
