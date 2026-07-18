<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Antrian - nomor antrian per poli per hari.
     */
    public function up(): void
    {
        Schema::create('antreans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('poli_id')->constrained('polis')->onUpdate('cascade')->onDelete('restrict');
            $table->date('tanggal');
            $table->integer('nomor_antrian')->comment('Nomor urut antrian dalam poli');
            $table->string('kode_antrian', 10)->comment('Kode antrian, misal: A001');
            $table->enum('status', ['Menunggu', 'Dipanggil', 'Dilewati', 'Selesai'])->default('Menunggu');
            $table->timestamp('dipanggil_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Pastikan nomor antrian unik per poli per hari
            $table->unique(['poli_id', 'tanggal', 'nomor_antrian']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antreans');
    }
};
