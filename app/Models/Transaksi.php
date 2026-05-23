<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'tb_transaksi'; 
    protected $primaryKey = 'id_transaksi'; 
    public $timestamps = false;

    protected $fillable = [
        'id_siswa', 
        'id_admin', 
        'tanggal_pinjam', 
        'tgl_kembali', 
        'status'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa'); //
    }

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi');
    }

    public function denda()
    {
        return $this->hasOne(Denda::class, 'id_transaksi');
    }
}