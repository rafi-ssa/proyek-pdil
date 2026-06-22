<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalTanki extends Model
{
    // Nama tabel di database
    protected $table = 'jadwal_tanki';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'stok_bensin_id',
        'tanggal_kedatangan',
        'jumlah',
        'supir',
        'plat_truk', // ✅ sudah diganti agar sesuai dengan kolom di database
        'status',
    ];

    // Relasi ke tabel stok_bensin
    public function stok()
    {
        return $this->belongsTo(StokBensin::class, 'stok_bensin_id');
    }
}
