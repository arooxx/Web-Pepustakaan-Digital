<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-50 via-indigo-50/20 to-slate-100 min-h-screen text-slate-800 font-sans">

    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="text-center space-y-3 mb-12">
            <span class="px-3 py-1 bg-indigo-50 border border-indigo-100 rounded-full text-xs font-bold text-indigo-600 uppercase tracking-widest">E-Guestbook</span>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Buku Tamu Digital</h1>
            <p class="text-slate-500 max-w-md mx-auto text-sm">Silakan isi data kehadiran Anda sebelum memanfaatkan fasilitas ruang baca perpustakaan.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200/70 shadow-xl shadow-slate-100/50">
                <h3 class="text-lg font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-user-check text-indigo-600"></i> Check-In Kunjungan
                </h3>
                <p class="text-xs text-slate-400 mb-6">Isi formulir di bawah ini menggunakan data asli Anda.</p>

                @if(session('success'))
                    <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl text-xs font-semibold flex items-center gap-2 animate-pulse">
                        <i class="fa-solid fa-circle-check text-sm"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="/buku-tamu/store" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama" required placeholder="Contoh: Muhammad Rafli" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Asal Instansi / Kelas</label>
                        <input type="text" name="instansi" required placeholder="Contoh: XII PPLG 2 / Universitas Pasundan" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Maksud Keperluan</label>
                        <textarea name="keperluan" rows="3" required placeholder="Contoh: Membaca buku referensi pemrograman Laravel dan mengerjakan tugas kelompok" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-bold text-sm rounded-xl hover:bg-indigo-700 active:scale-95 transition-all shadow-md shadow-indigo-100 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-signature text-xs"></i> Simpan Kehadiran
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pengunjung Jam Sekarang</h3>
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                </div>

                <div class="space-y-3">
                   @forelse($kunjungan_terbaru as $kt)
                        <div class="bg-white/80 backdrop-blur-sm p-4 rounded-2xl border border-slate-200/60 flex items-start gap-4 shadow-xs">
                            <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 rounded-xl flex items-center justify-center font-bold text-indigo-600 text-sm">
                                {{ strtoupper(substr($kt->nama, 0, 1)) }}
                            </div>
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-sm font-bold text-slate-800">{{ $kt->nama }}</h4>
                                    <span class="text-[10px] font-mono text-slate-400">{{ date('H:i', strtotime($kt->tanggal)) }} WIB</span>
                                </div>
                                <p class="text-xs font-medium text-slate-400">Asal: <span class="text-slate-600 font-semibold">{{ $kt->instansi }}</span></p>
                                <p class="text-xs text-slate-500 bg-slate-50 border border-slate-100 p-2.5 rounded-xl mt-1.5 font-medium">
                                    <span class="text-indigo-500 font-bold">Keperluan:</span> "{{ $kt->keperluan }}"
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center p-12 bg-white/50 border border-dashed border-slate-200 rounded-2xl text-slate-400 text-xs font-medium">
                            <i class="fa-solid fa-users-slash text-lg mb-2 block text-slate-300"></i> Belum ada tamu masuk hari ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</body>
</html>