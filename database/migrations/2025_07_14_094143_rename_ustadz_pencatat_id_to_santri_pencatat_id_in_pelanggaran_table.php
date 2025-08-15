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
        $table->renameColumn('ustadz_pencatat_id', 'santri_pencatat_id');
    });
}

public function down()
{
    Schema::table('pelanggaran', function (Blueprint $table) {
        $table->renameColumn('santri_pencatat_id', 'ustadz_pencatat_id');
    });
}
};
