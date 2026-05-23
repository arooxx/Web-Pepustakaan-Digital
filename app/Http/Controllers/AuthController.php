<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Buku;
use App\Models\BukuTamu;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = Admin::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'login' => true,
                'id_admin' => $user->id_admin,
                'nama' => $user->nama,
                'role' => $user->role
            ]);

            return redirect('/dashboard');
        }

        return redirect('/')->with('error', 'Username atau password salah');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }

    public function dashboard()
    {
        $total_buku = Buku::count();
        
        $peminjaman_chart = Transaksi::select(DB::raw("DATE_FORMAT(tanggal_pinjam, '%d %b') as tanggal"), DB::raw('count(*) as total'))
            ->groupBy('tanggal')
            ->orderBy('tanggal_pinjam', 'ASC')
            ->take(7)
            ->get();

        $buku_tamu_chart = BukuTamu::select(DB::raw("DATE_FORMAT(tanggal, '%d %b') as tanggal"), DB::raw('count(*) as total'))
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->take(7)
            ->get();

        // Kirim semua data ke view dashboard
        return view('dashboard', compact('total_buku', 'peminjaman_chart', 'buku_tamu_chart'));
    }
}
?>