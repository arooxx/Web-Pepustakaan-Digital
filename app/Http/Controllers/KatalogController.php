<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data buku beserta relasi kategori dan raknya
        $query = Buku::with(['rak', 'kategori']);

        // Logika fitur pencarian judul/penulis
        if ($request->has('search') && $request->search != '') {
            $query->where('judul', 'LIKE', '%' . $request->search . '%')
                ->orWhere('pengarang', 'LIKE', '%' . $request->search . '%'); // Memastikan menggunakan kolom 'pengarang'
        }

        // Logika filter status ketersediaan buku
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->status == 'dipinjam') {
                $query->where('stok', '<=', 0);
            }
        }

        $buku = $query->orderBy('id_buku', 'DESC')->get();

        // Mengarahkan ke file view katalog di resources/views/katalog/index.blade.php
        return view('katalog.index', compact('buku'));
    }
}