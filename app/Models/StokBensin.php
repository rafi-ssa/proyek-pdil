<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBensin extends Model
{
    protected $table = 'stok_bensin';

    protected $fillable = [
        'jenis_bbm',
        'total_stok',
        'kapasitas_tangki'
    ];

    // Relasi ke tabel log_stok
    public function log()
    {
        return $this->hasMany(LogStok::class, 'stok_bensin_id');
    }
}

