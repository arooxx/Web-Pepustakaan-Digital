<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Denda;

class DendaController extends Controller
{
    public function index()
    {
        $data = Denda::with(['transaksi.siswa', 'transaksi.detail.buku'])
            ->orderBy('status_bayar', 'DESC') // 'B' (Belum) tampil di atas
            ->orderBy('id_denda', 'DESC')
            ->get();

        return view('denda.index', compact('data'));
    }

    public function lunasi($id)
    {
        $denda = Denda::find($id);
        if ($denda) {
            $denda->update(['status_bayar' => 'L']); // Diubah menjadi Lunas ('L')
            return back()->with('success', 'Pembayaran denda keterlambatan berhasil dilunasi.');
        }
        return back()->with('error', 'Data denda gagal ditemukan.');
    }
}