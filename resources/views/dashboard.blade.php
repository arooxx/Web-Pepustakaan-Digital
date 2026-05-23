@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Ringkasan Sistem</h2>
            <p class="text-xs text-slate-400">Pantau aktivitas sirkulasi buku dan manajemen inventaris perpustakaan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div class="space-y-1">
                    <p class="text-xs text-slate-400 font-medium tracking-wide">Total Koleksi Buku</p>
                    <h3 class="text-2xl font-extrabold text-slate-800">{{ $total_buku }}</h3>
                </div>
                <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-lg border border-indigo-100">
                    <i class="fa-solid fa-book"></i>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div class="space-y-1">
                    <p class="text-xs text-slate-400 font-medium tracking-wide">Total Siswa</p>
                    <h3 class="text-2xl font-extrabold text-indigo-600">11</h3>
                </div>
                <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-lg border border-emerald-100">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div class="space-y-1">
                    <p class="text-xs text-slate-400 font-medium tracking-wide">Kategori Buku</p>
                    <h3 class="text-2xl font-extrabold text-amber-600">11</h3>
                </div>
                <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-lg border border-amber-100">
                    <i class="fa-solid fa-tags"></i>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div class="space-y-1">
                    <p class="text-xs text-slate-400 font-medium tracking-wide">Total Transaksi</p>
                    <h3 class="text-2xl font-extrabold text-purple-600">9</h3>
                </div>
                <div class="w-11 h-11 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-lg border border-purple-100">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-indigo-900 text-white p-6 rounded-2xl flex flex-col justify-between relative overflow-hidden shadow-xs min-h-[180px]">
                <div class="space-y-2 z-10">
                    <h3 class="text-lg font-bold">Selamat Datang, {{ session('nama', 'User') }}!</h3>
                    <p class="text-sm text-indigo-200 max-w-md">Anda masuk sebagai Admin. Pastikan semua sirkulasi buku tercatat dengan baik.</p>
                </div>
                <div class="z-10 mt-4">
                    <a href="/buku" class="inline-flex items-center gap-2 bg-white text-indigo-900 px-4 py-2.5 rounded-xl font-bold text-sm shadow-xs hover:bg-indigo-50 transition-all">
                        <i class="fa-solid fa-plus text-xs"></i> Tambah Buku Baru
                    </a>
                </div>
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-800/40 rounded-full blur-2xl"></div>
                <div class="absolute right-10 top-2 w-24 h-24 bg-indigo-700/30 rounded-full blur-xl"></div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
                <h3 class="text-sm font-bold text-slate-800 mb-3">Informasi Sistem</h3>
                <div class="space-y-4 flex-1 flex flex-col justify-center">
                    <div class="flex items-start gap-3">
                        <div class="text-slate-400 mt-0.5"><i class="fa-solid fa-server text-sm"></i></div>
                        <div>
                            <p class="text-xs text-slate-400 font-medium">Environment</p>
                            <p class="text-sm font-semibold text-slate-700">Laravel 11 / PHP 8.x</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="text-slate-400 mt-0.5"><i class="fa-solid fa-database text-sm"></i></div>
                        <div>
                            <p class="text-xs text-slate-400 font-medium">Database Engine</p>
                            <p class="text-sm font-semibold text-slate-700">MySQL / MariaDB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Tren Peminjaman Buku</h3>
                    <p class="text-xs text-slate-400">Total transaksi peminjaman buku 7 hari terakhir.</p>
                </div>
                <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-sm">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <div class="relative h-[280px]">
                <canvas id="chartPeminjaman"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Statistik Buku Tamu</h3>
                    <p class="text-xs text-slate-400">Jumlah kunjungan umum & siswa 7 hari terakhir.</p>
                </div>
                <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-sm">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
            </div>
            <div class="relative h-[280px]">
                <canvas id="chartBukuTamu"></canvas>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Konfigurasi Chart Peminjaman (Line Chart)
    const ctxPinjam = document.getElementById('chartPeminjaman').getContext('2d');
    new Chart(ctxPinjam, {
        type: 'line',
        data: {
            labels: {!! json_encode($peminjaman_chart->pluck('tanggal')) !!},
            datasets: [{
                label: 'Transaksi Pinjam',
                data: {!! json_encode($peminjaman_chart->pluck('total')) !!},
                borderColor: '#4f46e5', 
                backgroundColor: 'rgba(79, 70, 229, 0.05)',
                fill: true,
                tension: 0.3,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { 
                y: { 
                    beginAtZero: true,
                    min: 0,
                    max: 10, // Mengunci batas atas ke angka 10 sesuai permintaan
                    ticks: { stepSize: 2 } // Skala kelipatan 2 (0, 2, 4, 6, 8, 10)
                } 
            }
        }
    });

    // Konfigurasi Chart Buku Tamu (Bar Chart)
    const ctxTamu = document.getElementById('chartBukuTamu').getContext('2d');
    new Chart(ctxTamu, {
        type: 'bar',
        data: {
            labels: {!! json_encode($buku_tamu_chart->pluck('tanggal')) !!},
            datasets: [{
                label: 'Jumlah Pengunjung',
                data: {!! json_encode($buku_tamu_chart->pluck('total')) !!},
                backgroundColor: '#10b981', 
                borderRadius: 6,
                barThickness: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { 
                y: { 
                    beginAtZero: true,
                    min: 0,
                    max: 10, // Mengunci batas atas ke angka 10 sesuai permintaan
                    ticks: { stepSize: 2 } // Skala kelipatan 2 (0, 2, 4, 6, 8, 10)
                } 
            }
        }
    });
</script>
@endsection