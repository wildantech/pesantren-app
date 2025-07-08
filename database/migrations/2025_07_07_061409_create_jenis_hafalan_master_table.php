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
        Schema::create('jenis_hafalan_master', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Contoh: Kitab Safinatun Najah, Kitab Jurumiyah
            $table->text('description')->nullable();
            $table->integer('total_target_units'); // Total bait dalam kitab tersebut
            $table->string('unit_type')->default('Bait'); // Tipe unit, akan selalu 'Bait'
            $table->timestamps();
        });

        // Setelah membuat tabel master, kita perlu menambahkan foreign key ke tabel 'hafalan' yang sudah ada.
        // Pastikan migrasi ini dijalankan setelah tabel 'hafalan' dibuat.
        Schema::table('hafalan_santri', function (Blueprint $table) {
            // Tambahkan kolom baru sebagai foreign key yang merujuk ke 'jenis_hafalan_master'
            $table->unsignedBigInteger('jenis_hafalan_master_id')->nullable()->after('santri_id');

            // Tambahkan foreign key constraint
            $table->foreign('jenis_hafalan_master_id')->references('id')->on('jenis_hafalan_master')->onDelete('set null');

            // Tambahkan kolom untuk melacak siapa yang terakhir mengupdate hafalan
            $table->foreignId('last_updated_by_user_id')->nullable()->constrained('users')->onDelete('set null')->after('tanggal_setor');

            // Opsional: Jika Anda ingin memindahkan data dari 'jenis_hafalan' string ke 'jenis_hafalan_master_id'
            // Anda bisa menambahkan logika di sini atau di seeder/manual setelah migrasi.
            // Untuk saat ini, kolom 'jenis_hafalan' (string) akan tetap ada.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hafalan_santri', function (Blueprint $table) {
            $table->dropForeign(['jenis_hafalan_master_id']);
            $table->dropColumn('jenis_hafalan_master_id');
            $table->dropForeign(['last_updated_by_user_id']);
            $table->dropColumn('last_updated_by_user_id');
        });
        Schema::dropIfExists('jenis_hafalan_master');
    }
};
