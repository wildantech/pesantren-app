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
        Schema::table('santri', function (Blueprint $table) {
            $table->unsignedBigInteger('wali_user_id')->nullable()->after('user_id');

            // Jika kamu ingin buat relasi foreign key (tidak wajib)
            $table->foreign('wali_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse migrasi (rollback).
     */
    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->dropForeign(['wali_user_id']);
            $table->dropColumn('wali_user_id');
        });
    }
};
