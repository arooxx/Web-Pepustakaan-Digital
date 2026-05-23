@extends('layouts.app')

@section('content')
<div class="space-y-6 print:hidden">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Laporan Sirkulasi Perpustakaan</h2>
        <p class="text-xs text-slate-500">Saring dan unduh laporan riwayat transaksi peminjaman serta pengembalian buku.</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <form action="/transaksi/report" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Awal</label>
                <input type="date" name="tgl_awal" value="{{ $tgl_awal }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" value="{{ $tgl_akhir }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Status Transaksi</label>
                <select name="status" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Semua Status --</option>
                    <option value="P" {{ $status == 'P' ? 'selected' : '' }}>Sedang Dipinjam (P)</option>
                    <option value="K" {{ $status == 'K' ? 'selected' : '' }}>Sudah Kembali (K)</option>
                    <option value="KS" {{ $status == 'KS' ? 'selected' : '' }}>Kembali dengan Denda (KS)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2 bg-indigo-600 text-white font-semibold text-sm rounded-xl hover:bg-indigo-700 transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i> Filter
                </button>
                <button type="button" onclick="window.print()" class="flex-1 py-2 bg-slate-800 text-white font-semibold text-sm rounded-xl hover:bg-slate-900 transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-print text-xs"></i> Cetak/PDF
                </button>
            </div>
        </form>
    </div>
</div>

<div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-2xs mt-6 print:border-none print:shadow-none print:p-0">
    <div class="text-center space-y-1 mb-6 border-b-2 border-slate-800 pb-4">
        <h1 class="text-xl font-black text-slate-900 uppercase tracking-wide">Sistem Informasi Perpustakaan</h1>
        <p class="text-xs text-slate-500 font-medium">Laporan Transaksi Peminjaman dan Pengembalian Buku</p>
        @if($tgl_awal && $tgl_akhir)
            <p class="text-[11px] font-mono text-slate-600 bg-slate-100 inline-block px-2 py-0.5 rounded-md">Periode: {{ \Carbon\Carbon::parse($tgl_awal)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tgl_akhir)->format('d M Y') }}</p>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 print:bg-slate-200">
                    <th class="p-3 font-bold text-slate-700 uppercase tracking-wider w-12">No</th>
                    <th class="p-3 font-bold text-slate-700 uppercase tracking-wider">Anggota Siswa</th>
                    <th class="p-3 font-bold text-slate-700 uppercase tracking-wider">Daftar Buku</th>
                    <th class="p-3 font-bold text-slate-700 uppercase tracking-wider w-24">Tgl Pinjam</th>
                    <th class="p-3 font-bold text-slate-700 uppercase tracking-wider w-24">Tgl Kembali</th>
                    <th class="p-3 font-bold text-slate-700 uppercase tracking-wider w-20 text-center">Status</th>
                    <th class="p-3 font-bold text-slate-700 uppercase tracking-wider w-28 text-right">Denda</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($laporan as $index => $t)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-3 font-medium text-slate-500">{{ $index + 1 }}</td>
                        <td class="p-3">
                            <div class="font-bold text-slate-800">{{ $t->siswa->nama ?? 'N/A' }}</div>
                            <div class="text-[10px] text-slate-400 font-mono">NIS: {{ $t->siswa->nis ?? '-' }}</div>
                        </td>
                        <td class="p-3 space-y-1">
                            @foreach($t->detail as $det)
                                <div class="text-slate-700 font-medium">
                                    • {{ $det->buku->judul ?? 'Buku Terhapus' }} 
                                    <span class="text-[10px] text-slate-400 font-mono">({{ $det->id_buku }})</span>
                                </div>
                            @endforeach
                        </td>
                        <td class="p-3 font-mono text-slate-600">{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td class="p-3 font-mono text-slate-600">{{ \Carbon\Carbon::parse($t->tgl_kembali)->format('d/m/Y') }}</td>
                        <td class="p-3 text-center">
                            @if($t->status == 'P')
                                <span class="px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-md font-bold text-[10px] uppercase">Dipinjam</span>
                            @elseif($t->status == 'K')
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-md font-bold text-[10px] uppercase">Kembali</span>
                            @else
                                <span class="px-2 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-md font-bold text-[10px] uppercase">Denda</span>
                            @endif
                        </td>
                        <td class="p-3 text-right font-mono font-semibold text-slate-700">
                            {{ $t->denda && $t->denda->jumlah_denda > 0 ? 'Rp ' . number_format($t->denda->jumlah_denda, 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-medium italic">Tidak ditemukan riwayat transaksi yang cocok dengan kriteria filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="hidden print:grid grid-cols-3 mt-16 text-xs text-center">
        <div></div>
        <div></div>
        <div class="space-y-16">
            <div>
                <p class="text-slate-600">Kuningan, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
                <p class="font-bold text-slate-800">Kepala Perpustakaan,</p>
            </div>
            <div class="border-b border-slate-400 w-40 mx-auto"></div>
            <p class="text-[10px] font-mono text-slate-400">NIP. .........................</p>
        </div>
    </div>
</div>

<style>
    @media print {
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
        }
        nav, sidebar, .print\:hidden {
            display: none !important;
        }
    }
</style>
@endsection