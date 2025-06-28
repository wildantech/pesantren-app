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
        Schema::table('kehadiran', function (Blueprint $table) {
            // Menambahkan kolom mata_pelajaran_id setelah kolom santri_id
            // Dibuat nullable untuk mempermudah migrasi jika sudah ada data lama
            // Jika Anda yakin setiap kehadiran HARUS memiliki mata pelajaran,
            // Anda bisa mengubahnya menjadi ->nullable(false) setelah mengisi data lama.
            $table->unsignedBigInteger('mata_pelajaran_id')->nullable()->after('santri_id');

            // Menambahkan foreign key constraint
            // Jika mata_pelajaran dihapus, kolom mata_pelajaran_id di tabel kehadiran akan diset NULL
            $table->foreign('mata_pelajaran_id')
                  ->references('id')->on('mata_pelajaran')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kehadiran', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['mata_pelajaran_id']);
            // Kemudian hapus kolomnya
            $table->dropColumn('mata_pelajaran_id');
        });
    }
};