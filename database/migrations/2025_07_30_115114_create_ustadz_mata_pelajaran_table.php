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
        Schema::create('ustadz_mata_pelajaran', function (Blueprint $table) {
            $table->id(); // Opsional, bisa juga menggunakan primary(['ustadz_id', 'mata_pelajaran_id'])
            $table->foreignId('ustadz_id')->constrained('ustadz')->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('cascade');
            $table->timestamps(); // Menambahkan created_at dan updated_at

            // Membuat kombinasi ustadz_id dan mata_pelajaran_id menjadi unique
            // Ini mencegah satu ustadz mengampu mata pelajaran yang sama lebih dari sekali
            $table->unique(['ustadz_id', 'mata_pelajaran_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ustadz_mata_pelajaran');
    }
};
