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
Schema::create('ustadz', function (Blueprint $table) {
    $table->id();
    $table->string('nip')->unique()->nullable(); // NIP bisa opsional atau generate
    $table->string('nama_lengkap');
    $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
    $table->string('tempat_lahir');
    $table->date('tanggal_lahir');
    $table->text('alamat');
    $table->string('no_hp');
    $table->string('email')->unique(); // Email untuk login ustadz
    $table->string('spesialisasi')->nullable();
    $table->enum('status_aktif', ['Aktif', 'Cuti', 'Keluar'])->default('Aktif');
    $table->string('foto_profil')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ustadz');
    }
};
