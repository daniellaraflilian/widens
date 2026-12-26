<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('aktif')->default(true)->after('departemen_id');
            $table->boolean('wajib_ganti_password')->default(false)->after('aktif');
            $table->date('masa_mulai')->nullable()->after('wajib_ganti_password');
            $table->date('masa_selesai')->nullable()->after('masa_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['aktif', 'wajib_ganti_password', 'masa_mulai', 'masa_selesai']);
        });
    }
};