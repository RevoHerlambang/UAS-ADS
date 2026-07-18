<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel pivot rekam_medis_diagnosa - diagnosis pada setiap rekam medis.
     */
    public function up(): void
    {
        Schema::create('rekam_medis_diagnosas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekam_medis_id')->constrained('rekam_medis')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('diagnosa_id')->constrained('diagnosas')->onUpdate('cascade')->onDelete('restrict');
            $table->enum('tipe', ['Primer', 'Sekunder'])->default('Primer');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis_diagnosas');
    }
};
