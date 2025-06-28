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
Schema::create('nilai', function (Blueprint $table) {
    $table->id();
    $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade');
    $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('cascade');
    $table->string('jenis_nilai'); // Harian, UTS, UAS, Tugas
    $table->decimal('nilai', 5, 2); // Nilai bisa desimal, misal 85.50
    $table->date('tanggal_nilai');
    $table->foreignId('ustadz_pencatat_id')->constrained('ustadz')->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
