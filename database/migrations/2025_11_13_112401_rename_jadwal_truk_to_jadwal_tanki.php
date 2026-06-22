<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk rename tabel jadwal_truk menjadi jadwal_tanki
     */
    public function up(): void
    {
        // Rename hanya kalau jadwal_truk ada dan jadwal_tanki belum ada
        if (Schema::hasTable('jadwal_truk') && !Schema::hasTable('jadwal_tanki')) {
            Schema::rename('jadwal_truk', 'jadwal_tanki');
        }

        // Tambahkan kolom supir dan plat kalau belum ada
        if (Schema::hasTable('jadwal_tanki')) {
            Schema::table('jadwal_tanki', function (Blueprint $table) {
                if (!Schema::hasColumn('jadwal_tanki', 'supir')) {
                    $table->string('supir')->nullable()->after('jumlah');
                }
                if (!Schema::hasColumn('jadwal_tanki', 'plat_truk')) {
                    $table->string('plat_truk')->nullable()->after('supir');
                }
            });
        }
    }

    /**
     * Rollback migrasi (kembalikan ke jadwal_truk)
     */
    public function down(): void
    {
        if (Schema::hasTable('jadwal_tanki')) {
            Schema::table('jadwal_tanki', function (Blueprint $table) {
                if (Schema::hasColumn('jadwal_tanki', 'supir')) {
                    $table->dropColumn('supir');
                }
                if (Schema::hasColumn('jadwal_tanki', 'plat_truk')) {
                    $table->dropColumn('plat_truk');
                }
            });
        }

        // Rename balik hanya kalau jadwal_tanki ada dan jadwal_truk belum ada
        if (Schema::hasTable('jadwal_tanki') && !Schema::hasTable('jadwal_truk')) {
            Schema::rename('jadwal_tanki', 'jadwal_truk');
        }
    }
};
