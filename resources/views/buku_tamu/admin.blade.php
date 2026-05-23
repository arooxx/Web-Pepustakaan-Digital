@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Log Pengunjung Buku Tamu</h2>
            <p class="text-sm text-slate-500">Pantau, analisis, dan kelola rekaman data kunjungan harian perpus.</p>
        </div>
        <a href="/buku-tamu" target="_blank" class="px-4 py-2.5 bg-slate-800 text-white rounded-xl text-sm font-semibold hover:bg-slate-900 transition-all flex items-center gap-2 shadow-md">
            <i class="fa-solid fa-expand text-xs"></i> Monitor Layar Tamu
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 p-4 rounded-xl text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 text-center w-16">No</th>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4">Asal Instansi</th>
                        <th class="px-6 py-4">Maksud Keperluan</th>
                        <th class="px-6 py-4">Waktu Check-In</th>
                        <th class="px-6 py-4 text-center w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($semua_tamu as $index => $tamu)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-center font-mono text-xs text-slate-400">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $tamu->nama }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-500">{{ $tamu->instansi }}</td>
                        <td class="px-6 py-4 max-w-sm font-medium text-slate-600">{{ $tamu->keperluan }}</td>
                        <td class="px-6 py-4 text-slate-500 text-xs font-mono">
                            {{ date('d M Y, H:i', strtotime($tamu->tanggal)) }} WIB
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="/admin/buku-tamu/delete/{{ $tamu->id_tamu }}" onclick="return confirm('Hapus riwayat kunjungan tamu ini?')" 
                            class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-100 transition-all inline-block" title="Hapus Log">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-medium italic">Belum ada riwayat kunjungan tamu terekam di database.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection