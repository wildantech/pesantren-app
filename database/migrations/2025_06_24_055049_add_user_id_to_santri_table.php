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
        Schema::table('santri', function (Blueprint $table) {
            // Menambahkan kolom user_id
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            // 'foreignId' adalah shortcut untuk unsignedBigInteger dan menambahkan indeks
            // 'nullable()' berarti kolom ini bisa kosong, penting jika ada santri yang belum memiliki akun user
            // 'constrained()' akan membuat foreign key ke tabel 'users' (default)
            // 'onDelete('set null')' berarti jika user terkait dihapus, user_id di santri akan menjadi NULL
            // Anda bisa menggunakan ->constrained('nama_tabel_users') jika tabel user Anda bukan 'users'
            // atau onDelete('cascade') jika Anda ingin data santri ikut terhapus saat user terhapus (hati-hati dengan ini)

            // Opsional: Jika Anda ingin menambahkan index agar pencarian lebih cepat (foreignId sudah otomatis menambahkan index)
            // $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            // Menghapus foreign key terlebih dahulu
            $table->dropConstrainedForeignId('user_id'); // atau $table->dropForeign(['user_id']);
            // Kemudian hapus kolomnya
            $table->dropColumn('user_id');
        });
    }
};