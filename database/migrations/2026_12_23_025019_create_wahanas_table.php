<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wahana', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wahana');
            $table->text('deskripsi');
            $table->decimal('harga', 10, 2)->default(0);
            $table->string('gambar')->nullable();
            $table->enum('status', ['tersedia', 'tidak tersedia'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wahana');
    }
};
