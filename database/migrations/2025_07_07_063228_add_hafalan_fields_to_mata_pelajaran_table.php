<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hafalan_santri', function (Blueprint $table) {
            // Rename kolom jika perlu
            if (Schema::hasColumn('hafalan_santri', 'mata_pelajaran_id') &&
                !Schema::hasColumn('hafalan_santri', 'jenis_hafalan_master_id')) {
                $table->renameColumn('mata_pelajaran_id', 'jenis_hafalan_master_id');
            }

            // Tambahkan kolom last_updated_by_user_id jika belum ada
            if (!Schema::hasColumn('hafalan_santri', 'last_updated_by_user_id')) {
                $table->unsignedBigInteger('last_updated_by_user_id')->nullable()->after('tanggal_setoran');
            }
        });

        // Drop foreign key lama jika constraint sudah terlanjur ada
        Schema::table('hafalan_santri', function (Blueprint $table) {
            // Gunakan try-catch kalau perlu safety ekstra, atau drop langsung jika yakin
            try {
                $table->dropForeign('hafalan_santri_jenis_hafalan_master_id_foreign');
            } catch (\Throwable $e) {
                // Biarkan kalau tidak ada, hindari error
            }

            try {
                $table->dropForeign('hafalan_santri_last_updated_by_user_id_foreign');
            } catch (\Throwable $e) {
                // Sama seperti di atas
            }
        });

        // Tambahkan foreign key baru
        Schema::table('hafalan_santri', function (Blueprint $table) {
            if (Schema::hasColumn('hafalan_santri', 'jenis_hafalan_master_id')) {
                $table->foreign('jenis_hafalan_master_id')
                      ->references('id')
                      ->on('mata_pelajaran')
                      ->onDelete('cascade');
            }

            if (Schema::hasColumn('hafalan_santri', 'last_updated_by_user_id')) {
                $table->foreign('last_updated_by_user_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hafalan_santri', function (Blueprint $table) {
            // Drop foreign keys
            $table->dropForeign(['jenis_hafalan_master_id']);
            $table->dropForeign(['last_updated_by_user_id']);

            // Rename kembali kolom jika masih ada
            if (Schema::hasColumn('hafalan_santri', 'jenis_hafalan_master_id')) {
                $table->renameColumn('jenis_hafalan_master_id', 'mata_pelajaran_id');
            }

            // Hapus kolom tambahan
            if (Schema::hasColumn('hafalan_santri', 'last_updated_by_user_id')) {
                $table->dropColumn('last_updated_by_user_id');
            }
        });
    }
};