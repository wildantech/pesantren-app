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
        Schema::table('kepengurusan', function (Blueprint $table) {
            // Tambahkan kolom tanggal_mulai (pastikan tidak nullable jika selalu ada)
            $table->date('tanggal_mulai')->after('divisi')->nullable(); // Ubah ke non-nullable jika Anda ingin wajib
            // Tambahkan kolom tanggal_selesai (nullable karena opsional)
            $table->date('tanggal_selesai')->after('tanggal_mulai')->nullable();
            // Baris untuk 'is_active' DIHAPUS karena kolom sudah ada
            // $table->boolean('is_active')->default(true)->after('tanggal_selesai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kepengurusan', function (Blueprint $table) {
            // Hapus kolom saat rollback
            // Baris untuk 'is_active' DIHAPUS karena kolom sudah ada
            // $table->dropColumn('is_active');
            $table->dropColumn('tanggal_selesai');
            $table->dropColumn('tanggal_mulai');
        });
    }
};
