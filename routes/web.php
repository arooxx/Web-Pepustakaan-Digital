<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\BukuTamuController;
use App\Http\Controllers\KatalogController;

Route::get('/', [AuthController::class, 'index']);
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', [AuthController::class, 'dashboard']);

Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/create', [AdminController::class, 'create']);
Route::post('/admin/store', [AdminController::class, 'store']);
Route::get('/admin/edit/{id}', [AdminController::class, 'edit']);
Route::post('/admin/update/{id}', [AdminController::class, 'update']);
Route::get('/admin/delete/{id}', [AdminController::class, 'delete']);

Route::get('/rak', [RakController::class, 'index']);
Route::post('/rak/store', [RakController::class, 'store']);
Route::post('/rak/update/{id}', [RakController::class, 'update']);
Route::get('/rak/delete/{id}', [RakController::class, 'delete']);

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku/store', [BukuController::class, 'store']);
Route::post('/buku/update/{id}', [BukuController::class, 'update']);
Route::get('/buku/delete/{id}', [BukuController::class, 'delete']);

Route::get('/kategori', [KategoriController::class, 'index']);
Route::post('/kategori/store', [KategoriController::class, 'store']);
Route::post('/kategori/update/{id}', [KategoriController::class, 'update']);
Route::get('/kategori/delete/{id}', [KategoriController::class, 'delete']);

Route::get('/siswa', [SiswaController::class, 'index']);
Route::post('/siswa/store', [SiswaController::class, 'store']);
Route::post('/siswa/update/{id}', [SiswaController::class, 'update']);
Route::get('/siswa/delete/{id}', [SiswaController::class, 'delete']);

Route::get('/transaksi/report', [TransaksiController::class, 'report']);
Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::get('/transaksi/create', [TransaksiController::class, 'create']);
Route::post('/transaksi/store', [TransaksiController::class, 'store']);
Route::post('/transaksi/kembali/{id}', [TransaksiController::class, 'kembalikan']);

Route::get('/denda', [DendaController::class, 'index']);
Route::post('/denda/lunasi/{id}', [DendaController::class, 'lunasi']);

Route::get('/buku-tamu', [BukuTamuController::class, 'index']);
Route::post('/buku-tamu/store', [BukuTamuController::class, 'store']);

Route::get('/admin/buku-tamu', [BukuTamuController::class, 'dashboardAdmin']);
Route::get('/admin/buku-tamu/delete/{id}', [BukuTamuController::class, 'delete']);

Route::get('/katalog', [KatalogController::class, 'index']);

// API kecil untuk scanner mencari data buku
Route::get('/api/buku-lookup/{id}', function($id) {
    // Membersihkan spasi tak terlihat di awal atau akhir teks QR
    $cleanIsbn = trim($id);

    $buku = \App\Models\Buku::where('isbn', $cleanIsbn)->first();

    if ($buku) {
        // Memastikan jumlah buku di rak masih tersedia 
        if ($buku->stok > 0) { 
            return response()->json(['exists' => true, 'data' => $buku]);
        }
        return response()->json(['exists' => false, 'message' => "Buku ditemukan, tetapi stok fisik di rak habis."]);
    }

    // Jika ISBN tidak ditemukan di database
    return response()->json([
        'exists' => false, 
        'message' => "Buku dengan ISBN: '".$id."' tidak terdaftar di sistem perpustakaan."
    ]);
});
?>