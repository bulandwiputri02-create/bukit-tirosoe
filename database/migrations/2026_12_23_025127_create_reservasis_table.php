<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->string('nama_pengunjung');
            $table->string('no_hp');
            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->integer('jumlah_pengunjung');
            $table->integer('jumlah_tenda')->default(0);
            $table->text('catatan')->nullable();
            $table->enum('status', [
                'menunggu',
                'dikonfirmasi',
                'ditolak',
                'selesai'
            ])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
