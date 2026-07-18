<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Pembayaran - data pembayaran per kunjungan pasien.
     */
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('no_pembayaran', 20)->unique();
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('pasien_id')->constrained('pasiens')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('petugas_id')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->decimal('biaya_pendaftaran', 12, 2)->default(0);
            $table->decimal('biaya_pemeriksaan', 12, 2)->default(0);
            $table->decimal('biaya_tindakan', 12, 2)->default(0);
            $table->decimal('biaya_obat', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->decimal('bayar', 12, 2)->default(0);
            $table->decimal('kembali', 12, 2)->default(0);
            $table->enum('metode_pembayaran', ['Tunai', 'BPJS', 'Transfer', 'Asuransi Lain'])->default('Tunai');
            $table->enum('status', ['Pending', 'Lunas', 'Dikembalikan'])->default('Pending');
            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
