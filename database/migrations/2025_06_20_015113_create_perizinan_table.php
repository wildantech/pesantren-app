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
Schema::create('perizinan', function (Blueprint $table) {
    $table->id();
    $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade');
    $table->string('jenis_izin'); // Pulang, Keluar, Sakit
    $table->date('tanggal_pengajuan');
    $table->date('tanggal_mulai_izin');
    $table->date('tanggal_selesai_izin');
    $table->text('alasan_izin');
    $table->enum('status_persetujuan', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
    $table->foreignId('ustadz_penyetuju_id')->nullable()->constrained('ustadz')->onDelete('set null');
    $table->text('catatan_penyetuju')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perizinan');
    }
};
