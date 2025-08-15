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
    Schema::table('pelanggaran', function (Blueprint $table) {
        // Drop foreign key lama yang masih mengarah ke tabel ustadz
        $table->dropForeign('pelanggaran_ustadz_pencatat_id_foreign');

        // Tambahkan foreign key baru ke tabel santri
        $table->foreign('santri_pencatat_id')
              ->references('id')
              ->on('santri')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
