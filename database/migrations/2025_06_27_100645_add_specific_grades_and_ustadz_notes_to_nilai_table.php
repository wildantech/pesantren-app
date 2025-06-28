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
            Schema::table('nilai', function (Blueprint $table) {
                // Menambahkan kolom untuk nilai spesifik
                $table->integer('nilai_hafalan')->nullable()->after('nilai');
                $table->integer('nilai_pembacaan')->nullable()->after('nilai_hafalan');
                $table->integer('nilai_pemahaman')->nullable()->after('nilai_pembacaan');
                // Menambahkan kolom untuk catatan ustadz
                $table->text('catatan_ustadz')->nullable()->after('nilai_pemahaman');

                // Jika sebelumnya ada kolom 'keterangan' yang tidak lagi dibutuhkan,
                // Anda bisa menghapusnya di sini. Namun, karena Anda mengatakan
                // 'keterangan' belum ada di DB, baris ini mungkin tidak diperlukan.
                // if (Schema::hasColumn('nilai', 'keterangan')) {
                //     $table->dropColumn('keterangan');
                // }
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::table('nilai', function (Blueprint $table) {
                // Menghapus kolom-kolom baru jika migrasi di-rollback
                $table->dropColumn([
                    'nilai_hafalan',
                    'nilai_pembacaan',
                    'nilai_pemahaman',
                    'catatan_ustadz'
                ]);
            });
        }
    };
    