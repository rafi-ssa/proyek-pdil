<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_stok', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel stok_bensin
            $table->foreignId('stok_bensin_id')
                  ->constrained('stok_bensin')
                  ->onDelete('cascade');

            // Masuk atau keluar
            $table->enum('tipe', ['masuk', 'keluar']);

            // Jumlah stok yang berubah
            $table->integer('jumlah');

            // Catatan tambahan (opsional)
            $table->string('keterangan')->nullable();

            // Nama petugas (kalau perlu tahu siapa yang input)
            $table->string('petugas')->nullable();

            // Waktu log otomatis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_stok');
    }
};
