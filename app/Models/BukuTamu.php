<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuTamu extends Model
{
    // Diubah menjadi tb_buku_tamu sesuai database Anda saat ini
    protected $table = 'tb_buku_tamu'; 
    
    // Tetap menggunakan id_tamu sesuai primary key di struktur database
    protected $primaryKey = 'id_tamu'; 
    
    public $timestamps = false; 

    protected $fillable = [
        'nama',
        'instansi',
        'keperluan'
    ];
}