<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Perpustakaan Digital</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col">

    <header class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white relative overflow-hidden py-16 px-6">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-indigo-600/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-10 top-0 w-64 h-64 bg-violet-600/15 rounded-full blur-2xl"></div>

        <div class="max-w-6xl mx-auto text-center space-y-5 relative z-10">
            <span class="px-3 py-1 bg-indigo-500/20 text-indigo-300 rounded-full text-xs font-semibold tracking-wider uppercase border border-indigo-500/30">
                E-Katalog Perpustakaan
            </span>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Jelajahi Jendela Dunia</h1>
            <p class="text-sm md:text-base text-slate-300 max-w-lg mx-auto font-medium">
                Cari, temukan, dan periksa ketersediaan buku favorit Anda secara real-time sebelum meminjam.
            </p>

            <div class="pt-2">
                <a href="/buku-tamu" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow-md shadow-indigo-950/50 hover:from-indigo-500 hover:to-violet-500 hover:scale-105 transition-all duration-300">
                    <i class="fa-solid fa-book-open-reader text-sm"></i>
                    Isi Buku Tamu Pengunjung
                </a>
            </div>

            <div class="max-w-xl mx-auto pt-4">
                <form action="/katalog" method="GET" class="relative flex items-center">
                    <div class="absolute left-4 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik judul buku, penulis, atau kategori..." 
                        class="w-full pl-11 pr-24 py-3.5 bg-white/10 backdrop-blur-md text-white placeholder-slate-400 rounded-2xl border border-white/10 focus:outline-none focus:border-indigo-500 focus:bg-white focus:text-slate-800 transition-all text-sm font-medium shadow-lg">
                    <button type="submit" class="absolute right-2.5 px-4 py-2 bg-indigo-600 text-white font-bold text-xs rounded-xl hover:bg-indigo-500 transition-all cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-6xl w-full mx-auto px-6 py-10 flex-1 space-y-8">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-5">
            <div class="flex items-center gap-2 font-bold text-slate-800">
                <i class="fa-solid fa-book-bookmark text-indigo-600"></i>
                <h2>Daftar Koleksi Buku</h2>
                <span class="text-xs bg-slate-200 text-slate-600 px-2 py-0.5 rounded-md font-semibold">{{ $buku->count() }} Judul</span>
            </div>
            
            <div class="flex gap-2 p-1 bg-slate-200/60 rounded-xl w-fit text-xs font-bold">
                <a href="/katalog" class="px-3 py-2 rounded-lg transition-all {{ !request('status') ? 'bg-white text-slate-800 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}"> Semua </a>
                <a href="/katalog?status=tersedia" class="px-3 py-2 rounded-lg transition-all {{ request('status') == 'tersedia' ? 'bg-white text-emerald-600 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}"> Tersedia </a>
                <a href="/katalog?status=dipinjam" class="px-3 py-2 rounded-lg transition-all {{ request('status') == 'dipinjam' ? 'bg-white text-rose-600 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}"> Dipinjam </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            
            @forelse($buku as $b)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col group overflow-hidden">
                
                <div class="h-44 bg-gradient-to-br from-indigo-50 to-slate-100 flex items-center justify-center relative border-b border-slate-100 group-hover:from-indigo-100/70 transition-all">
                    
                    <span class="absolute top-3 left-3 bg-white/80 backdrop-blur-xs text-slate-600 border border-slate-200 text-[10px] font-bold px-2.5 py-1 rounded-lg">
                        {{ $b->kategori->nama_kategori ?? 'Umum' }}
                    </span>

                    <div class="text-indigo-400 group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-book-open text-5xl"></i>
                    </div>

                    @if(($b->stok ?? 1) > 0)
                        <span class="absolute bottom-3 right-3 bg-emerald-50 text-emerald-600 border border-emerald-200 text-[10px] font-extrabold px-2.5 py-1 rounded-lg flex items-center gap-1.5 shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Tersedia
                        </span>
                    @else
                        <span class="absolute bottom-3 right-3 bg-rose-50 text-rose-600 border border-rose-200 text-[10px] font-extrabold px-2.5 py-1 rounded-lg flex items-center gap-1.5 shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Dipinjam
                        </span>
                    @endif
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-1.5">
                        <h3 class="font-bold text-slate-800 text-sm line-clamp-2 leading-snug group-hover:text-indigo-600 transition-colors" title="{{ $b->judul }}">
                            {{ $b->judul }}
                        </h3>
                        <p class="text-xs font-semibold text-slate-400 flex items-center gap-1">
                            <i class="fa-solid fa-pen-nib text-[10px]"></i> 
                            {{ $b->pengarang ? $b->pengarang : 'Nama Pengarang Belum Diisi' }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-medium text-slate-500">
                        <div class="flex items-center gap-1">
                            <i class="fa-solid fa-folder text-amber-500"></i>
                            <span>Rak: <strong class="text-slate-700 font-bold">{{ $b->rak->nama_rak ?? 'Utama' }}</strong></span>
                        </div>
                        <div class="text-slate-400 font-mono">
                            Tahun: {{ $b->tahun_terbit ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white border border-dashed border-slate-300 p-16 text-center rounded-2xl text-slate-400 space-y-3">
                <div class="text-3xl text-slate-300"><i class="fa-solid fa-book-bookmark"></i></div>
                <p class="text-sm font-medium">Maaf, buku yang Anda cari tidak ditemukan atau data masih kosong.</p>
                <a href="/katalog" class="inline-block text-xs font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-4 py-2 rounded-xl hover:bg-indigo-100 transition-all">Lihat Semua Koleksi</a>
            </div>
            @endforelse

        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 px-6 text-center text-xs font-medium text-slate-400">
        &copy; 2026 Perpustakaan Digital. All Rights Reserved. Hubungi Admin untuk prosedur registrasi anggota baru.
    </footer>

</body>
</html>