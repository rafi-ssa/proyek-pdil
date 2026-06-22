<<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek kalau tabel jadwal_tanki memang ada
        if (Schema::hasTable('jadwal_tanki')) {
            Schema::table('jadwal_tanki', function (Blueprint $table) {
                if (!Schema::hasColumn('jadwal_tanki', 'supir')) {
                    $table->string('supir')->after('jumlah');
                }
                if (!Schema::hasColumn('jadwal_tanki', 'plat_truk')) {
                    $table->string('plat_truk')->after('supir');
                }
            });
        }
    }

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
    }
};
