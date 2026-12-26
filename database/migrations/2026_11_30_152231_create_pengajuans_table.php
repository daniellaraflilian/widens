<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('jenis');                      // izin, sakit, koreksi
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();        // khusus koreksi
            $table->time('jam_pulang')->nullable();       // khusus koreksi
            $table->text('alasan');
            $table->string('bukti')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, disetujui, ditolak
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};