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
        Schema::create('stok_bensin', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_bbm');       // contoh: Pertalite, Pertamax, Solar
            $table->integer('total_stok');     // jumlah stok dalam liter
            $table->integer('kapasitas_tangki'); // kapasitas maksimum tangki
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_bensin');
    }
};
