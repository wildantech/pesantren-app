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
       // ... di dalam public function up()
Schema::create('santri', function (Blueprint $table) {
    $table->id();
    $table->string('nisn')->unique();
    $table->string('nama_lengkap');
    $table->string('nama_panggilan')->nullable();
    $table->string('tempat_lahir');
    $table->date('tanggal_lahir');
    $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
    $table->string('agama');
    $table->text('alamat');
    $table->string('no_hp_santri')->nullable();
    $table->string('angkatan_masuk');
    $table->enum('status_aktif', ['Aktif', 'Non-aktif', 'Lulus', 'Dikeluarkan'])->default('Aktif');
    $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null'); // Relasi ke tabel kelas
    $table->foreignId('asrama_id')->nullable()->constrained('asrama')->onDelete('set null'); // Relasi ke tabel asrama
    $table->string('foto_profil')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santri');
    }
};
