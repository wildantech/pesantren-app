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
        Schema::table('ustadz', function (Blueprint $table) {
            // Tambahkan kolom kelas_id sebagai foreign key ke tabel 'kelas'
            // nullable() agar ustadz bisa tidak terhubung ke kelas tertentu (misal: admin)
            // onDelete('set null') akan mengatur kelas_id menjadi null jika kelas yang direferensikan dihapus
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ustadz', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['kelas_id']);
            // Kemudian hapus kolom
            $table->dropColumn('kelas_id');
        });
    }
};
