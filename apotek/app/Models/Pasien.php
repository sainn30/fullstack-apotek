<?php

namespace App\Models;

use App\Models\Penjualan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pasien extends Model
{
    protected $table = 'pasien';
    protected $primaryKey = 'id_pasien';
    protected $fillable = [
        'id_pasien', 
        'nama_pasien', 
        'username',
        'alamat', 
        'no_hp'];

    public $timestamps = false;


    public function penjualan() {
        return $this->hasMany(Penjualan::class, 'id_pasien');
    }
}


