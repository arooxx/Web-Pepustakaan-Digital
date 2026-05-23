@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Kategori Buku</h2>
            <p class="text-sm text-slate-500">Kelola kelompok atau genre buku untuk mempermudah klasifikasi pengarsipan perpustakaan.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/kategori" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-tags text-indigo-600"></i> Semua Kategori
            </a>
            <a href="/kategori?mode=create" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-all flex items-center gap-2 shadow-md shadow-indigo-100">
                <i class="fa-solid fa-plus"></i> Tambah Kategori
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 p-4 rounded-xl text-sm flex items-center gap-3 shadow-xs">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ==================== FORM CREATE ==================== --}}
    @if($mode == 'create')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-folder-plus text-indigo-600"></i> Buat Kategori Baru
        </h3>
        <form method="POST" action="/kategori/store" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" required placeholder="Contoh: Pemrograman, Novel, Sejarah"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/kategori" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl text-sm hover:bg-indigo-700 transition-all shadow-md shadow-indigo-100">Simpan Kategori</button>
            </div>
        </form>
    </div>

    {{-- ==================== FORM EDIT ==================== --}}
    @elseif($mode == 'edit')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-pen-to-square text-amber-600"></i> Edit Kategori
        </h3>
        <form method="POST" action="/kategori/update/{{ $edit->id_kategori }}">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ $edit->nama_kategori }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/kategori" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-amber-600 text-white font-semibold rounded-xl text-sm hover:bg-amber-700 transition-all shadow-md shadow-amber-100">Update Kategori</button>
            </div>
        </form>
    </div>

    {{-- ==================== TABEL LIST DATA ==================== --}}
    @else
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 text-center w-20">No</th>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4 text-center w-40">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($data as $no => $row)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-center font-semibold text-slate-400">{{ $no+1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="p-2 rounded-lg bg-slate-100 text-slate-500 font-mono text-xs">#{{ $row->id_kategori }}</span>
                                <span class="font-bold text-slate-800">{{ $row->nama_kategori }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="/kategori?mode=edit&id={{ $row->id_kategori }}" class="p-2 bg-amber-50 text-amber-600 rounded-xl border border-amber-100 hover:bg-amber-100 transition-colors" title="Ubah Nama">
                                    <i class="fa-solid fa-pen text-xs"></i>
                                </a>
                                <a href="/kategori/delete/{{ $row->id_kategori }}" onclick="return confirm('Menghapus kategori ini dapat mempengaruhi klasifikasi buku terkait. Lanjutkan?')" class="p-2 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 hover:bg-rose-100 transition-colors" title="Hapus Kategori">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-slate-400 font-medium">Belum ada data kategori terkumpul.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection