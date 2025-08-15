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
        Schema::table('izin_mapels', function (Blueprint $table) {
            // Tambahkan kolom catatan_ustadz
            // Kita akan menempatkannya setelah kolom 'status' yang sudah ada
            $table->text('catatan_ustadz')->nullable()->after('status');

            // Tambahkan ustadz_penyetuju_id
            // Pastikan Anda memiliki tabel 'ustadz' yang direferensikan
            $table->foreignId('ustadz_penyetuju_id')->nullable()->constrained('ustadz')->onDelete('set null')->after('catatan_ustadz');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('izin_mapels', function (Blueprint $table) {
            // Hapus foreign key terlebih dahulu
            $table->dropForeign(['ustadz_penyetuju_id']);
            // Kemudian hapus kolom
            $table->dropColumn(['catatan_ustadz', 'ustadz_penyetuju_id']);
        });
    }
};
