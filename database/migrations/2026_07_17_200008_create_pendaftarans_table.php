<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Pendaftaran - setiap kunjungan pasien ke Puskesmas.
     */
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran', 20)->unique()->comment('Nomor urut pendaftaran');
            $table->foreignId('pasien_id')->constrained('pasiens')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('poli_id')->constrained('polis')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('dokter_id')->nullable()->constrained('dokters')->onUpdate('cascade')->nullOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->date('tanggal_kunjungan');
            $table->enum('jenis_kunjungan', ['Baru', 'Lama'])->default('Lama')->comment('Pasien baru atau lama');
            $table->enum('jenis_pembayaran', ['Umum', 'BPJS', 'Asuransi Lain'])->default('Umum');
            $table->string('no_bpjs', 20)->nullable();
            $table->enum('status', ['Menunggu', 'Dipanggil', 'Dalam Pemeriksaan', 'Selesai', 'Batal'])->default('Menunggu');
            $table->text('keluhan_utama')->nullable()->comment('Keluhan yang disampaikan saat pendaftaran');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
