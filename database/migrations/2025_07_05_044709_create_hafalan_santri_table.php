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
        Schema::create('hafalan_santri', function (Blueprint $table) {
            $table->id();
            // Foreign key ke tabel santri
            $table->unsignedBigInteger('santri_id');
            $table->foreign('santri_id')->references('id')->on('santri')->onDelete('cascade');

            // Foreign key ke tabel mata_pelajaran (hanya kitab yang is_hafalan_book = true)
            $table->unsignedBigInteger('mata_pelajaran_id');
            $table->foreign('mata_pelajaran_id')->references('id')->on('mata_pelajaran')->onDelete('cascade');

            // Progres hafalan (misal: bait ke berapa, halaman ke berapa)
            $table->integer('progress_point')->default(0);
            
            // Ustadz yang terakhir meng-update (yang menjadi mustahiq kelas santri tersebut)
            $table->unsignedBigInteger('last_updated_by_ustadz_id')->nullable();
            $table->foreign('last_updated_by_ustadz_id')->references('id')->on('ustadz')->onDelete('set null');

            // Tanggal setoran terakhir
            $table->date('tanggal_setoran')->nullable();

            $table->timestamps();

            // Membuat kombinasi santri_id dan mata_pelajaran_id unik
            // Ini memastikan satu santri hanya punya satu record progres per kitab
            $table->unique(['santri_id', 'mata_pelajaran_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hafalan_santri');
    }
};
