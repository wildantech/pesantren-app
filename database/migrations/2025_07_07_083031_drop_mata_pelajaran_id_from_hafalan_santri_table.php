<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menjalankan migrasi untuk menghapus kolom 'mata_pelajaran_id'.
     */
    public function up(): void
    {
        Schema::table('hafalan_santri', function (Blueprint $table) {
            // Periksa apakah kolom 'mata_pelajaran_id' ada sebelum mencoba menghapusnya.
            if (Schema::hasColumn('hafalan_santri', 'mata_pelajaran_id')) {
                $table->dropColumn('mata_pelajaran_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     * Membalikkan migrasi jika diperlukan (menambahkan kembali kolom yang dihapus).
     * CATATAN: Jika ada data di kolom ini, data tersebut akan hilang saat 'up' dijalankan.
     * Mengembalikan kolom ini saat 'down' tidak akan mengembalikan data yang hilang.
     */
    public function down(): void
    {
        Schema::table('hafalan_santri', function (Blueprint $table) {
            // Tambahkan kembali kolom mata_pelajaran_id jika migrasi dibatalkan.
            // Sesuaikan tipe data dan constraint jika diperlukan.
            $table->bigInteger('mata_pelajaran_id')->nullable(); // Atau ->unsignedBigInteger()->nullable()
        });
    }
};
