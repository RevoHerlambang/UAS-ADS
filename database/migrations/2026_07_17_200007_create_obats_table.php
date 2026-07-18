<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Obat - data master obat-obatan.
     */
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_obat_id')->constrained('kategori_obats')->onUpdate('cascade')->onDelete('restrict');
            $table->string('kode_obat', 20)->unique()->comment('Kode unik obat');
            $table->string('nama_obat');
            $table->string('nama_generik')->nullable();
            $table->string('satuan', 30)->comment('Satuan: tablet, kapsul, ml, dll');
            $table->enum('bentuk', ['Tablet', 'Kapsul', 'Sirup', 'Injeksi', 'Salep', 'Tetes', 'Inhaler', 'Lainnya'])->default('Tablet');
            $table->text('komposisi')->nullable();
            $table->text('indikasi')->nullable();
            $table->text('kontraindikasi')->nullable();
            $table->integer('stok')->default(0)->comment('Stok saat ini');
            $table->integer('stok_minimum')->default(10)->comment('Batas stok minimum untuk alert');
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
