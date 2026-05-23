<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'tb_buku';
    protected $primaryKey = 'id_buku';

    // karena id_buku varchar (bukan auto increment)
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_buku',
        'isbn',
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'stok',
        'jumlah_buku_tersedia',
        'jumlah_buku_dipinjam',
        'id_rak',
        'id_kategori',
        'qr',
        'cover'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    // Relasi ke tabel Rak
    public function rak()
    {
        return $this->belongsTo(Rak::class, 'id_rak');
    }

    // Relasi ke tabel Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
    
}