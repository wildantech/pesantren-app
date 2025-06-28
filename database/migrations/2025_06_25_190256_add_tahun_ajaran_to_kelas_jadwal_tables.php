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
    $table->string('tahun_ajaran')->nullable()->after('tanggal_nilai');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelas_jadwal_tables', function (Blueprint $table) {
            //
        });
    }
};
