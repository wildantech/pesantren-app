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
        Schema::create('kelas_mata_pelajaran', function (Blueprint $table) {
            $table->id(); // Kolom ID untuk tabel pivot (opsional, tapi disarankan)

            // Foreign key untuk tabel 'kelas'
            $table->foreignId('kelas_id')
                  ->constrained('kelas') // Menghubungkan ke tabel 'kelas'
                  ->onDelete('cascade'); // Jika kelas dihapus, entri di pivot juga dihapus

            // Foreign key untuk tabel 'mata_pelajaran'
            $table->foreignId('mata_pelajaran_id')
                  ->constrained('mata_pelajaran') // Menghubungkan ke tabel 'mata_pelajaran'
                  ->onDelete('cascade'); // Jika mata pelajaran dihapus, entri di pivot juga dihapus

            // Menambahkan unique constraint untuk mencegah duplikasi entri
            // Artinya, satu kelas hanya bisa memiliki satu mata pelajaran tertentu satu kali
            $table->unique(['kelas_id', 'mata_pelajaran_id']);

            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas_mata_pelajaran');
    }
};

