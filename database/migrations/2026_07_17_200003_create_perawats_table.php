<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel Perawat - profil perawat yang bertugas di Puskesmas.
     */
    public function up(): void
    {
        Schema::create('perawats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('poli_id')->nullable()->constrained('polis')->onUpdate('cascade')->nullOnDelete();
            $table->string('nip', 20)->unique()->nullable()->comment('Nomor Induk Pegawai');
            $table->string('sip', 50)->nullable()->comment('Surat Izin Praktik');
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
        Schema::dropIfExists('perawats');
    }
};
