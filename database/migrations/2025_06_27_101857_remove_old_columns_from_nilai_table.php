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
                // Periksa dulu apakah kolomnya ada sebelum dihapus
                if (Schema::hasColumn('nilai', 'tanggal_nilai')) {
                    $table->dropColumn('tanggal_nilai');
                }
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
                // Untuk rollback, Anda perlu menambahkan kembali kolomnya jika dibutuhkan di masa depan.
                // Sesuaikan tipe data dan nullable sesuai definisi awal Anda.
                // $table->date('tanggal_nilai')->nullable();
                // $table->string('keterangan')->nullable();
            });
        }
    };
    