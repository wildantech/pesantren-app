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
        Schema::table('asrama', function (Blueprint $table) {
            $table->enum('jenis_asrama', ['Putra', 'Putri'])->after('nama_asrama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asrama', function (Blueprint $table) {
            $table->dropColumn('jenis_asrama');
        });
    }
};
