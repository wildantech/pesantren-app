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
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            // Menandai apakah kitab ini adalah kitab hafalan
            $table->boolean('is_hafalan_book')->default(false)->after('deskripsi'); // Sesuaikan posisi 'after' jika perlu
            // Total halaman/ayat/bait untuk kitab hafalan (nullable karena tidak semua kitab hafalan)
            $table->integer('total_halaman_ayat_bait')->nullable()->after('is_hafalan_book');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->dropColumn('is_hafalan_book');
            $table->dropColumn('total_halaman_ayat_bait');
        });
    }
};
