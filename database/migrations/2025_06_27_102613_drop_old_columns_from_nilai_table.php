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
                // Menghapus kolom 'nilai' lama
                if (Schema::hasColumn('nilai', 'nilai')) {
                    $table->dropColumn('nilai');
                }
                // Menghapus kolom 'jenis_nilai' (jika masih ada)
                if (Schema::hasColumn('nilai', 'jenis_nilai')) {
                    $table->dropColumn('jenis_nilai');
                }
                // Menghapus kolom 'tanggal_nilai' (jika masih ada)
                if (Schema::hasColumn('nilai', 'tanggal_nilai')) {
                    $table->dropColumn('tanggal_nilai');
                }
                // Menghapus kolom 'keterangan' (jika masih ada dari implementasi sebelumnya)
                if (Schema::hasColumn('nilai', 'keterangan')) {
                    $table->dropColumn('keterangan');
                }
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::table('nilai', function (Blueprint $table) {
                // Menambahkan kembali kolom-kolom ini jika migrasi di-rollback.
                // Sesuaikan tipe data dan properti (nullable, default) sesuai definisi asli Anda.
                // Penting: Pastikan definisi ini sesuai jika Anda perlu rollback!
                // Anda mungkin perlu meninjau definisi kolom-kolom ini dari migrasi awal Anda.

                // $table->decimal('nilai', 8, 2)->nullable(); // Contoh jika nilai aslinya decimal/float dan nullable
                // $table->string('jenis_nilai')->nullable();
                // $table->date('tanggal_nilai')->nullable();
                // $table->string('keterangan')->nullable();
            });
        }
    };
    