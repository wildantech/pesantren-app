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
            // Memastikan kolom ustadz_id ada sebelum mengubahnya
            // Jika kolom ini belum ada, Anda harus menambahkannya terlebih dahulu di migrasi terpisah
            // Contoh: $table->unsignedBigInteger('ustadz_id')->nullable()->after('mapel_id');

            // Mengubah kolom ustadz_id menjadi nullable
            $table->unsignedBigInteger('ustadz_id')->nullable()->change();

            // Opsional: Jika Anda ingin menambahkan foreign key constraint di sini
            // Pastikan tabel 'ustadz' sudah ada sebelum menjalankan migrasi ini
            // $table->foreign('ustadz_id')->references('id')->on('ustadz')->onDelete('set null');
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('izin_mapels', function (Blueprint $table) {
            // Mengembalikan kolom ustadz_id menjadi non-nullable saat rollback
            // Hati-hati: Jika ada nilai NULL di kolom ini, rollback akan gagal.
            // Anda mungkin perlu menghapus foreign key terlebih dahulu jika ada.
            // $table->dropForeign(['ustadz_id']);
            $table->unsignedBigInteger('ustadz_id')->nullable(false)->change();
        });
    }
};

