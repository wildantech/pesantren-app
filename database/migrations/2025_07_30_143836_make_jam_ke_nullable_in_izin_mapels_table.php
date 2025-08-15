        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;

        return new class extends Migration
        {
            /**
             * Jalankan migrasi.
             */
            public function up(): void
            {
                Schema::table('izin_mapels', function (Blueprint $table) {
                    // Memastikan kolom jam_ke ada sebelum mengubahnya
                    // Jika kolom ini belum ada, Anda harus menambahkannya terlebih dahulu di migrasi terpisah
                    // Contoh: $table->integer('jam_ke')->nullable()->after('kelas_id');

                    // Mengubah kolom jam_ke menjadi nullable
                    $table->integer('jam_ke')->nullable()->change();
                });
            }

            /**
             * Balikkan migrasi.
             */
            public function down(): void
            {
                Schema::table('izin_mapels', function (Blueprint $table) {
                    // Mengembalikan kolom jam_ke menjadi non-nullable saat rollback
                    // Hati-hati: Jika ada nilai NULL di kolom ini, rollback akan gagal.
                    $table->integer('jam_ke')->nullable(false)->change(); 
                });
            }
        };
        