<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('izin_mapels', function (Blueprint $table) {
        $table->unsignedBigInteger('mapel_id')->nullable()->after('kelas_id');
        $table->dropColumn('mapel'); // drop kolom lama (optional)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('izin_mapel', function (Blueprint $table) {
            //
        });
    }
};
