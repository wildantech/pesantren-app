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
Schema::create('pelanggaran', function (Blueprint $table) {
    $table->id();
    $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade');
    $table->string('jenis_pelanggaran'); // Ringan, Sedang, Berat
    $table->text('deskripsi_pelanggaran');
    $table->integer('poin_pelanggaran');
    $table->date('tanggal_pelanggaran');
    $table->foreignId('ustadz_pencatat_id')->constrained('ustadz')->onDelete('cascade');
    $table->text('tindakan_disipliner')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggaran');
    }
};
