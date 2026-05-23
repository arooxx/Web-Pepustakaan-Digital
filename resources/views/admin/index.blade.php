@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Pengguna (Admin)</h2>
            <p class="text-sm text-slate-500">Kelola identitas akun admin petugas lapangan dan konfigurasi tingkat otoritas hak akses.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/admin" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-user-group text-indigo-600"></i> Daftar Petugas
            </a>
            <a href="/admin?mode=create" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-all flex items-center gap-2 shadow-md shadow-indigo-100">
                <i class="fa-solid fa-user-plus"></i> Tambah Akun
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
            <i class="fa-solid fa-user-shield text-indigo-600"></i> Buat Akun Petugas Baru
        </h3>

        <form method="POST" action="/admin/store" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama lengkap"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Username Log In</label>
                <input type="text" name="username" required placeholder="Contoh: petugas_rudi"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Kata Sandi / Password</label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter rahasia"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Tingkat Jabatan (Role)</label>
                <select name="role" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    <option value="1">Kepala Perpustakaan</option>
                    <option value="2">Pustakawan</option>
                </select>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/admin" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl text-sm hover:bg-indigo-700 transition-all shadow-md shadow-indigo-100">Simpan Akun</button>
            </div>
        </form>
    </div>

    {{-- ==================== MODE EDIT ==================== --}}
    @elseif($mode == 'edit')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-user-pen text-amber-600"></i> Konfigurasi Akun Admin
        </h3>

        <form method="POST" action="/admin/update/{{ $edit->id_admin }}">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ $edit->nama }}" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Username Log In</label>
                    <input type="text" name="username" value="{{ $edit->username }}" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Ubah Kata Sandi</label>
                    <input type="password" name="password" placeholder="Biarkan kosong jika tidak diganti"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    <p class="text-[11px] text-slate-400 mt-1.5 font-medium">*Kosongkan jika tidak ingin mengubah kata sandi lama.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Tingkat Jabatan (Role)</label>
                    <select name="role" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                        <option value="1" {{ $edit->role == 1 ? 'selected' : '' }}>Kepala Perpustakaan</option>
                        <option value="2" {{ $edit->role == 2 ? 'selected' : '' }}>Pustakawan</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <a href="/admin" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                    <button type="submit" class="px-5 py-2.5 bg-amber-600 text-white font-semibold rounded-xl text-sm hover:bg-amber-700 transition-all shadow-md shadow-amber-100">Update Akun</button>
                </div>
            </div>
        </form>
    </div>

    {{-- ==================== MODE LIST ==================== --}}
    @else
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 text-center w-16">No</th>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4">Username Akun</th>
                        <th class="px-6 py-4">Hak Akses Sistem</th>
                        <th class="px-6 py-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @foreach($data as $no => $row)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-center font-semibold text-slate-400">{{ $no+1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs border border-indigo-100">
                                    {{ strtoupper(substr($row->nama, 0, 1)) }}
                                </div>
                                <span class="font-bold text-slate-800">{{ $row->nama }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-500">{{ $row->username }}</td>
                        <td class="px-6 py-4">
                            @if($row->role == 1)
                                <span class="bg-purple-50 text-purple-700 border border-purple-100 px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wide">
                                    <i class="fa-solid fa-crown mr-1 text-[10px]"></i> Kepala Perpus
                                </span>
                            @elseif($row->role == 2)
                                <span class="bg-blue-50 text-blue-700 border border-blue-100 px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wide">
                                    <i class="fa-solid fa-user-tie mr-1 text-[10px]"></i> Pustakawan
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="/admin?mode=edit&id={{ $row->id_admin }}" class="p-2 bg-amber-50 text-amber-600 rounded-xl border border-amber-100 hover:bg-amber-100 transition-colors" title="Ubah Profil">
                                    <i class="fa-solid fa-user-gear text-xs"></i>
                                </a>
                                <a href="/admin/delete/{{ $row->id_admin }}" onclick="return confirm('Apakah Anda yakin ingin menghapus hak akses admin ini?')" class="p-2 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 hover:bg-rose-100 transition-colors" title="Eliminasi Akun">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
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