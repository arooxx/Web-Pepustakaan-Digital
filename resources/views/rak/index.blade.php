@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Rak Buku</h2>
            <p class="text-sm text-slate-500">Buat klasifikasi denah ruangan rak penyimpanan fisik buku agar sirkulasi pencarian lebih efisien.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/rak" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-layer-group text-indigo-600"></i> List Rak
            </a>
            <a href="/rak?mode=create" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-all flex items-center gap-2 shadow-md shadow-indigo-100">
                <i class="fa-solid fa-plus"></i> Tambah Rak Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 p-4 rounded-xl text-sm flex items-center gap-3 shadow-xs">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ==================== MODE CREATE ==================== --}}
    @if($mode == 'create')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-folder-plus text-indigo-600"></i> Buat Kategori Ruangan Rak Baru
        </h3>

        <form method="POST" action="/rak/store" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Kelompok Rak</label>
                <input type="text" name="nama_rak" required placeholder="Contoh: Rak 05 - Sastra Klasik"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Deskripsi Lokasi Fisik</label>
                <input type="text" name="lokasi" required placeholder="Contoh: Lantai 2, Ruang Belakang"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/rak" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl text-sm hover:bg-indigo-700 transition-all shadow-md shadow-indigo-100">Simpan Lokasi</button>
            </div>
        </form>
    </div>

    {{-- ==================== MODE EDIT ==================== --}}
    @elseif($mode == 'edit')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-folder-gear text-amber-600"></i> Sunting Konfigurasi Lokasi Rak
        </h3>

        <form method="POST" action="/rak/update/{{ $edit->id_rak }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Kelompok Rak</label>
                <input type="text" name="nama_rak" value="{{ $edit->nama_rak }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Deskripsi Lokasi Fisik</label>
                <input type="text" name="lokasi" value="{{ $edit->lokasi }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/rak" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-amber-600 text-white font-semibold rounded-xl text-sm hover:bg-amber-700 transition-all shadow-md shadow-amber-100">Update Lokasi</button>
            </div>
        </form>
    </div>

    {{-- ==================== MODE LIST ==================== --}}
    @else
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden max-w-4xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 text-center w-16">No</th>
                        <th class="px-6 py-4">Nama Rak Tempat Buku</th>
                        <th class="px-6 py-4">Koordinat / Lokasi Fisik</th>
                        <th class="px-6 py-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @foreach($data as $no => $row)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-center font-semibold text-slate-400">{{ $no+1 }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800">
                            <div class="flex items-center gap-2">
                                <span class="text-slate-400"><i class="fa-solid fa-box-archive text-sm"></i></span>
                                <span>{{ $row->nama_rak }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-500">
                            <i class="fa-solid fa-location-dot text-rose-500/80 mr-1 text-xs"></i> {{ $row->lokasi }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="/rak?mode=edit&id={{ $row->id_rak }}" class="p-2 bg-amber-50 text-amber-600 rounded-xl border border-amber-100 hover:bg-amber-100 transition-colors" title="Edit Rak">
                                    <i class="fa-solid fa-pen text-xs"></i>
                                </a>
                                <a href="/rak/delete/{{ $row->id_rak }}" onclick="return confirm('Apakah Anda sangat yakin ingin menghapus rak ini?')" class="p-2 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 hover:bg-rose-100 transition-colors" title="Hapus Lokasi Rak">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection