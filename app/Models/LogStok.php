<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogStok extends Model
{
    use HasFactory;

    protected $table = 'log_stok';
    protected $fillable = ['stok_bensin_id', 'tipe', 'jumlah', 'keterangan', 'petugas'];

    public function stok()
    {
        return $this->belongsTo(StokBensin::class, 'stok_bensin_id');
    }
}
