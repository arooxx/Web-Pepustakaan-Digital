<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'tb_detail_transaksi'; 
    protected $primaryKey = 'id_detail'; //
    public $timestamps = false;

    protected $fillable = [
        'id_transaksi', 
        'id_buku', 
        'jumlah', 
        'status_kembali'
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku'); //
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi'); //
    }
}