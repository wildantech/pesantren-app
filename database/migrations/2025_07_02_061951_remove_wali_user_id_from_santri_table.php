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
    Schema::table('santri', function (Blueprint $table) {
        // Hapus foreign key-nya dulu
        $table->dropForeign(['wali_id']);

        // Baru drop kolomnya
        $table->dropColumn('wali_id');
    });
}

public function down()
{
    Schema::table('santri', function (Blueprint $table) {
        $table->foreignId('wali_id')->nullable()->constrained('users')->onDelete('set null');
    });
}
};
