<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rak extends Model
{
    protected $table = 'tb_rak';
    protected $primaryKey = 'id_rak';

    public $timestamps = false;

    protected $fillable = [
        'nama_rak',
        'lokasi'
    ];

    // relasi ke buku
    public function buku()
    {
        return $this->hasMany(Buku::class, 'id_rak');
    }
}