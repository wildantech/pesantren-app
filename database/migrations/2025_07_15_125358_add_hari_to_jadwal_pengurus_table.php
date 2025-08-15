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
    Schema::table('jadwal_pengurus', function (Blueprint $table) {
        $table->string('hari')->after('kepengurusan_id'); // atau sesuaikan posisi
    });
}

public function down()
{
    Schema::table('jadwal_pengurus', function (Blueprint $table) {
        $table->dropColumn('hari');
    });
}
};
