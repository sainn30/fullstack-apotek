<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    protected $table = 'kasir';
    protected $primaryKey = 'id_kasir';
    protected $fillable = [
        'id_kasir',
        'nama',
        'username',
        'password'
    ];

    public $timestamps = false;

    public function penjualan() {
        return $this->hasMany(Penjualan::class, 'id_kasir');
    }
}
