<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'tb_denda'; //
    protected $primaryKey = 'id_denda'; //
    public $timestamps = false;

    protected $fillable = [
        'id_transaksi', 
        'jumlah_denda', 
        'status_bayar'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi'); //
    }
}