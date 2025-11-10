<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';
    protected $primaryKey = 'id_detail_penjualan';
    protected $fillable = [
        'id_detail_penjualan',
        'id_penjualan',
        'id_obat',
        'jumlah',
        'harga_jual'
    ];

    public $timestamps = false;

    public function penjualan() {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }

    public function obat() {
        return $this->belongsTo(Obat::class, 'id_obat');
    }
}
