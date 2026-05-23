<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Rak;
use App\Models\Kategori;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        // ambil data buku + relasi
        $data = Buku::all();

        // dropdown
        $rak = Rak::all();
        $kategori = Kategori::all();

        // mode tampilan
        $mode = $request->mode;
        $edit = null;

        if ($mode == 'edit') {
            $edit = Buku::find($request->id);
        }

        return view('buku.index', compact(
            'data', 
            'rak', 
            'kategori', 
            'mode', 
            'edit'
            ));
    }

    public function store(Request $request)
    {
        //nama file qr
        $filename = 'QR_'.$request->isbn.'.png';

        //generate qr (pakai API biar tidak butuh imagick)
        $qrPath = public_path('qr/'.$filename);

        if (!file_exists(public_path('qr'))) {
            mkdir(public_path('qr'), 0777, true);
        }

        file_put_contents(
            $qrPath,
            file_get_contents("https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=".$request->isbn)
        );

        //simpan ke database
        Buku::create([
            'id_buku' => $request->id_buku,
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'jumlah_buku_tersedia' => $request->stok,
            'jumlah_buku_dipinjam' => 0,
            'id_rak' => $request->id_rak,
            'id_kategori' => $request->id_kategori,
            'qr' => $filename,
            'cover' => '-'
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);

        $filename = 'QR_'.$request->isbn.'.png';
        $qrPath = public_path('qr/'.$filename);

        //pastikan folder ada
        if (!file_exists(public_path('qr'))) {
            mkdir(public_path('qr'), 0777, true);
        }

        //generate QR selalu
        file_put_contents(
            $qrPath,
            file_get_contents("https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=".$request->isbn)
        );

        $buku->update([
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'id_rak' => $request->id_rak,
            'id_kategori' => $request->id_kategori,
            'qr' => $filename
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil diupdate');
    }

    public function delete($id)
{
    $buku = Buku::find($id);

    if (!$buku) {
        return redirect('/buku')->with('error', 'Data buku tidak ditemukan.');
    }

    if (!empty($buku->qr)) {
        $qrPath = public_path('qr/' . $buku->qr);
        
        if (file_exists($qrPath)) {
            unlink($qrPath);
        }
    }

    $buku->delete();

    return redirect('/buku')->with('success', 'Data buku dan QR-Code berhasil dihapus');
}
}