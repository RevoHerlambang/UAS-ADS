<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Stok Obat - ledger pergerakan stok obat (masuk/keluar).
     */
    public function up(): void
    {
        Schema::create('stok_obats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')->constrained('obats')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->enum('jenis', ['Masuk', 'Keluar', 'Koreksi'])->comment('Jenis mutasi stok');
            $table->integer('jumlah')->comment('Jumlah stok yang berubah');
            $table->integer('stok_sebelum')->comment('Stok sebelum mutasi');
            $table->integer('stok_sesudah')->comment('Stok sesudah mutasi');
            $table->string('referensi')->nullable()->comment('Referensi: no_resep, no_faktur, dll');
            $table->text('keterangan')->nullable();
            $table->timestamp('tanggal_mutasi');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_obats');
    }
};
