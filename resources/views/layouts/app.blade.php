<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased">

    <div class="flex min-h-screen">
        
        <aside class="w-[220px] bg-slate-900 text-slate-300 flex flex-col fixed h-full z-20 shadow-xl">
            <div class="p-5 flex items-center justify-center gap-2 border-b border-slate-800">
                <h2 class="text-white font-bold tracking-wider text-lg">PERPUS</h2>
            </div>

            <nav class="flex-1 p-3 space-y-1 mt-3 overflow-y-auto">
                <a href="/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('dashboard') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-house text-sm w-4"></i> Dashboard
                </a>
                
                <a href="/admin" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('admin') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-user-shield text-sm w-4"></i> Data Admin
                </a>
                
                <a href="/buku" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('buku*') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-book text-sm w-4"></i> Data Buku
                </a>
                
                <a href="/siswa" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('siswa*') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-user-graduate text-sm w-4"></i> Data Siswa
                </a>
                
                <a href="/kategori" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('kategori*') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-tags text-sm w-4"></i> Kategori
                </a>
                
                <a href="/rak" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('rak*') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-folder text-sm w-4"></i> Rak Buku
                </a>
                
                <a href="/transaksi" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ (Request::is('transaksi') || Request::is('transaksi/create') || Request::is('transaksi/*/edit')) ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-arrows-rotate text-sm w-4"></i> Transaksi
                </a>

                <a href="/transaksi/report" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('transaksi/report*') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-file-invoice text-sm w-4"></i> Laporan Transaksi
                </a>
                
                <a href="/denda" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('denda*') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-wallet text-sm w-4"></i> Denda
                </a>

                <a href="/admin/buku-tamu" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-medium text-sm hover:bg-slate-800 hover:text-white {{ Request::is('admin/buku-tamu*') ? 'bg-indigo-600 text-white' : '' }}">
                    <i class="fa-solid fa-book-open-reader text-sm w-4"></i> Buku Tamu
                </a>
                
                <div class="border-t border-slate-800 my-4"></div>
                
                <a href="/logout" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-rose-400 hover:bg-rose-950/30 font-medium text-sm transition-all">
                    <i class="fa-solid fa-right-from-bracket text-sm w-4"></i> Logout
                </a>
            </nav>
        </aside>

        <div class="flex-1 pl-[220px] flex flex-col min-h-screen">
            
            <header class="bg-white border-b border-slate-200 py-3.5 px-6 mx-6 mt-4 rounded-2xl flex items-center justify-between shadow-xs">
                <div class="text-slate-800 font-bold tracking-wide">
                    Dashboard Perpustakaan
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-xs text-slate-400 font-medium tracking-wide">Selamat Datang,</p>
                        <p class="text-sm font-bold text-indigo-600">{{ session('nama', 'User') }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold border border-indigo-100 shadow-xs">
                        {{ strtoupper(substr(session('nama', 'U'), 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="p-6 flex-1">
                @yield('content')
            </main>
            
        </div>
    </div>

</body>
</html>