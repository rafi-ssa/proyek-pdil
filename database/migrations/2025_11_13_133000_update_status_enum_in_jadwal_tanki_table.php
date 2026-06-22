<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_tanki', function (Blueprint $table) {
            $table->enum('status', ['belum datang', 'dalam perjalanan', 'sudah datang'])
                  ->default('belum datang')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_tanki', function (Blueprint $table) {
            $table->enum('status', ['belum datang', 'sudah datang'])
                  ->default('belum datang')
                  ->change();
        });
    }
};

