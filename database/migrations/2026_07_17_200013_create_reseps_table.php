<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Resep - resep yang ditulis dokter per kunjungan.
     */
    public function up(): void
    {
        Schema::create('reseps', function (Blueprint $table) {
            $table->id();
            $table->string('no_resep', 20)->unique()->comment('Nomor resep unik');
            $table->foreignId('rekam_medis_id')->constrained('rekam_medis')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('dokter_id')->constrained('dokters')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('pasien_id')->constrained('pasiens')->onUpdate('cascade')->onDelete('restrict');
            $table->text('catatan_resep')->nullable()->comment('Catatan tambahan dari dokter');
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'])->default('Menunggu');
            $table->foreignId('apoteker_id')->nullable()->constrained('users')->onUpdate('cascade')->nullOnDelete();
            $table->timestamp('diserahkan_at')->nullable()->comment('Waktu obat diserahkan ke pasien');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseps');
    }
};
