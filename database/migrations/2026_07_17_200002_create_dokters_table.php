<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Dokter - profil dokter yang bertugas di Puskesmas.
     */
    public function up(): void
    {
        Schema::create('dokters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('poli_id')->constrained('polis')->onUpdate('cascade')->onDelete('restrict');
            $table->string('nip', 20)->unique()->nullable()->comment('Nomor Induk Pegawai');
            $table->string('str', 50)->nullable()->comment('Surat Tanda Registrasi');
            $table->string('spesialisasi')->default('Dokter Umum');
            $table->text('bio')->nullable();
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
        Schema::dropIfExists('dokters');
    }
};
