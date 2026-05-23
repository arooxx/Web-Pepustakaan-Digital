<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Denda;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        // Memperbaiki error pemicu awal, memanggil relasi 'detail.buku' dengan aman
        $data = Transaksi::with(['siswa', 'detail.buku', 'denda'])
            ->orderBy('id_transaksi', 'DESC')
            ->get();
            
        return view('transaksi.index', compact('data'));
    }

    public function create(Request $request)
    {
        $siswa = Siswa::where('status', 'A')->get();
        $siswa_pilih = null;
        $sisa_kuota = 3;

        if ($request->id_siswa) {
            $siswa_pilih = Siswa::find($request->id_siswa);
            
            // Hitung total buku yang sedang dipinjam (status_kembali = 'P')
            $buku_dipinjam = DetailTransaksi::whereHas('transaksi', function($q) use ($request) {
                $q->where('id_siswa', $request->id_siswa);
            })->where('status_kembali', 'P')->sum('jumlah');

            $sisa_kuota = 3 - $buku_dipinjam;
            if($sisa_kuota < 0) $sisa_kuota = 0;
        }

        return view('transaksi.create', compact('siswa', 'siswa_pilih', 'sisa_kuota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_buku' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $tanggal_pinjam = date('Y-m-d');
            $tgl_kembali = date('Y-m-d', strtotime('+14 days')); // Aturan b: Otomatis +14 Hari

            // Buat master transaksi
            $transaksi = Transaksi::create([
                'id_siswa' => $request->id_siswa,
                'id_admin' => session('id_admin') ?? 1, // Fallback jika session admin kosong
                'tanggal_pinjam' => $tanggal_pinjam,
                'tgl_kembali' => $tgl_kembali,
                'status' => 'P'
            ]);

            foreach ($request->id_buku as $id_buku) {
                // Input ke tabel detail_transaksi
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_buku' => $id_buku,
                    'jumlah' => 1,
                    'status_kembali' => 'P'
                ]);

                // Aturan b: manipulasi stok buku
                $buku = Buku::find($id_buku);
                if ($buku) {
                    $buku->decrement('jumlah_buku_tersedia');
                    $buku->increment('jumlah_buku_dipinjam');
                }
            }

            DB::commit();
            return redirect('/transaksi')->with('success', 'Peminjaman buku berhasil diproses.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses sirkulasi: ' . $e->getMessage());
        }
    }

    public function kembalikan($id)
    {
        DB::beginTransaction();
        try {
            $transaksi = Transaksi::with('detail')->find($id);
            if (!$transaksi || $transaksi->status == 'K') {
                return back()->with('error', 'Transaksi tidak ditemukan atau sudah dikembalikan.');
            }

            // Perbarui status induk transaksi
            $transaksi->update(['status' => 'K']);

            // Hitung Keterlambatan Denda (Aturan c & denda jika ada)
            $tgl_deadline = strtotime($transaksi->tgl_kembali);
            $tgl_hari_ini = strtotime(date('Y-m-d'));

            if ($tgl_hari_ini > $tgl_deadline) {
                $selisih_hari = ($tgl_hari_ini - $tgl_deadline) / (60 * 60 * 24);
                $tarif_denda_per_hari = 2000; // Menggunakan tarif Rp 2.000,- / hari
                $total_denda = $selisih_hari * $tarif_denda_per_hari;

                // Daftarkan tagihan denda ke tb_denda dengan status Belum Bayar ('B')
                Denda::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'jumlah_denda' => $total_denda,
                    'status_bayar' => 'B'
                ]);
            }

            // Aturan c: Kembalikan alokasi stok buku & ubah status detail_transaksi
            foreach ($transaksi->detail as $item) {
                $item->update(['status_kembali' => 'K']);

                $buku = Buku::find($item->id_buku);
                if ($buku) {
                    $buku->increment('jumlah_buku_tersedia');
                    $buku->decrement('jumlah_buku_dipinjam');
                }
            }

            DB::commit();
            return back()->with('success', 'Buku berhasil dikembalikan ke rak penyimpanan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
    public function report(Request $request)
    {
        // Mengambil filter dari form (jika ada)
        $tgl_awal = $request->get('tgl_awal');
        $tgl_akhir = $request->get('tgl_akhir');
        $status = $request->get('status');

        // Query dasar dengan memanggil relasi siswa, detail buku, dan denda
        $query = Transaksi::with(['siswa', 'detail.buku', 'denda'])->orderBy('tanggal_pinjam', 'DESC');

        // Filter berdasarkan rentang tanggal pinjam
        if ($tgl_awal && $tgl_akhir) {
            $query->whereBetween('tanggal_pinjam', [$tgl_awal, $tgl_akhir]);
        }

        // Filter berdasarkan status transaksi ('P' = Pinjam, 'K' = Kembali)
        if ($status) {
            $query->where('status', $status);
        }

        $laporan = $query->get();

        return view('transaksi.report', compact('laporan', 'tgl_awal', 'tgl_akhir', 'status'));
    }
}