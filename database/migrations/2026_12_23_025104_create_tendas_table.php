<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenda', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tenda');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_sewa', 10, 2)->default(0);
            $table->integer('jumlah_stok')->default(0);
            $table->string('gambar')->nullable();
            $table->enum('status', ['tersedia', 'tidak tersedia'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenda');
    }
};
