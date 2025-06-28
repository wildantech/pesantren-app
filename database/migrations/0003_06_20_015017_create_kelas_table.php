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
// ... di dalam public function up()
Schema::create('kelas', function (Blueprint $table) {
    $table->id();
    $table->string('nama_kelas');
    // Kolom 'level_pendidikan' DIHAPUS
    $table->string('tahun_ajaran');
    $table->foreignId('mustahiq_id')->nullable()->constrained('ustadz')->onDelete('set null'); // Diganti menjadi mustahiq_id
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
