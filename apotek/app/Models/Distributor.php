<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $table = 'distributor';
    protected $primaryKey = 'id_distributor';
    protected $fillable = [
        'id_distributor',
        'nama',
        'alamat',
        'no_hp'
    ];

    public $timestamps = false;

    public function pembelian() {
        return $this->hasMany(Pembelian::class, 'id_distributor');
    }
}
