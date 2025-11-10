<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';
    protected $fillable = [
        'id_penjualan',
        'id_pasien',
        'id_kasir',
        'tanggal_jual',
        'total'
    ];

    public $timestamps = false;
    
    public function detail_penjualan() {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan');
    }

    public function kasir() {
        return $this->belongsTo(Kasir::class, 'id_kasir');
    }

    public function pasien() {
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }
}
