<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'id_obat';
    protected $fillable = [
        'id_obat',
        'nama_obat',
        'satuan',
        'harga',
        'stok'
    ];

    public $timestamps = false;

    public function detail_penjualan() {
        return $this->hasMany(DetailPenjualan::class, 'id_obat');
    }

    public function detail_pembelian() {
        return $this->hasMany(DetailPembelian::class, 'id_obat');
    }

    public function log_stok() {
        return $this->hasMany(LogStok::class, 'id_obat');
    }
}
