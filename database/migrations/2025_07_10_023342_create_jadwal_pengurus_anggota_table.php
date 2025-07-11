<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_pengurus_anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_pengurus_id')->constrained('jadwal_pengurus')->onDelete('cascade');
            $table->morphs('anggota'); // Menambahkan kolom anggota_id (unsignedBigInteger) dan anggota_type (string)
            $table->timestamps();

            // Opsional: tambahkan unique constraint jika satu anggota hanya dapat ditugaskan sekali per jadwal
            // $table->unique(['jadwal_pengurus_id', 'anggota_id', 'anggota_type'], 'unique_jadwal_anggota');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pengurus_anggota');
    }
};
