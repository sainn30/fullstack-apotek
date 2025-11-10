<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogStok extends Model
{
    protected $table = 'log_stok';
    protected $primaryKey = 'id_log';
    protected $fillable = [
        'id_log',
        'id_obat',
        'stok_before',
        'stok_after'
    ];

    public $timestamps = false;

    public function obat() {
        return $this->belongsTo(Obat::class, 'id_obat');
    }
}
