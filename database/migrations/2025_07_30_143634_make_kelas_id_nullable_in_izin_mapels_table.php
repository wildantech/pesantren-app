<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('izin_mapels', function (Blueprint $table) {
            // Memastikan kolom kelas_id ada sebelum mengubahnya
            // Jika kolom ini belum ada, Anda harus menambahkannya terlebih dahulu di migrasi terpisah.
            // Contoh: $table->unsignedBigInteger('kelas_id')->nullable()->after('mapel_id');
            // Jika sudah ada, baris di bawah ini akan mengubahnya menjadi nullable.
            $table->unsignedBigInteger('kelas_id')->nullable()->change();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('izin_mapels', function (Blueprint $table) {
            // Mengembalikan kolom kelas_id menjadi non-nullable saat rollback
            // Hati-hati: Jika ada nilai NULL di kolom ini, rollback akan gagal.
            $table->unsignedBigInteger('kelas_id')->nullable(false)->change(); 
        });
    }
};
