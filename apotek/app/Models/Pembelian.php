<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'id_pembelian';
    protected $fillable = [
        'id_pembelian',
        'id_distributor', 
        'tanggal_beli'
    ];

    public $timestamps = false;

    public function distributor() {
        return $this->belongsTo(Distributor::class, 'id_distributor');
    }

    public function detail_pembelian() {
        return $this->hasMany(DetailPembelian::class, 'id_pembelian');
    }
}
