<?php

namespace App\Http\Controllers;

use App\Models\BukuTamu;
use Illuminate\Http\Request;

class BukuTamuController extends Controller
{
    // Tampilan Halaman Depan untuk Pengunjung Umum (General User)
    public function index()
    {
        // Mengurutkan berdasarkan kolom 'tanggal'
        $kunjungan_terbaru = BukuTamu::orderBy('tanggal', 'DESC')->take(5)->get();
        return view('buku_tamu.index', compact('kunjungan_terbaru'));
    }

    // Fungsi Menyimpan Data Tamu Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'instansi' => 'required|string|max:100',
            'keperluan' => 'required|string',
        ]);

        BukuTamu::create([
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'keperluan' => $request->keperluan
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Kunjungan Anda berhasil dicatat.');
    }

    // Tampilan Halaman Dashboard Admin
    public function dashboardAdmin()
    {
        // Mengurutkan berdasarkan kolom 'tanggal'
        $semua_tamu = BukuTamu::orderBy('tanggal', 'DESC')->get();
        return view('buku_tamu.admin', compact('semua_tamu'));
    }

    // Fungsi Hapus Data Tamu (Akses Admin)
    public function delete($id)
    {
        $tamu = BukuTamu::findOrFail($id);
        $tamu->delete();

        return redirect()->back()->with('success', 'Log riwayat kunjungan berhasil dihapus.');
    }
}