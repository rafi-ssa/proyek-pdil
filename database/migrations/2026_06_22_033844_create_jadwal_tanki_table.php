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
        Schema::create('jadwal_tanki', function (Blueprint $table) {

            $table->id();

            $table->foreignId('stok_bensin_id')
                ->constrained('stok_bensin')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_kedatangan');

            $table->integer('jumlah');

            $table->string('supir');

            $table->string('plat_truk');

            $table->enum('status', [
                'belum datang',
                'dalam perjalanan',
                'sudah datang'
            ])->default('belum datang');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_tanki');
    }
};
