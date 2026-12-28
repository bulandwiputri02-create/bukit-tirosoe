<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->foreignId('tenda_id')
                ->nullable()
                ->after('jumlah_tenda')
                ->constrained('tenda')
                ->nullOnDelete();

            $table->integer('jumlah_tenda_sewa')
                ->default(0)
                ->after('tenda_id');

            $table->decimal('total_biaya', 12, 2)
                ->default(0)
                ->after('jumlah_tenda_sewa');
        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropForeign(['tenda_id']);
            $table->dropColumn([
                'tenda_id',
                'jumlah_tenda_sewa',
                'total_biaya',
            ]);
        });
    }
};
