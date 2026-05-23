@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Keanggotaan Siswa</h2>
            <p class="text-sm text-slate-500">Kelola informasi biodata serta status keaktifan hak pinjam anggota sirkulasi perpustakaan.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/siswa" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-users text-indigo-600"></i> Daftar Anggota
            </a>
            <a href="/siswa?mode=create" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-all flex items-center gap-2 shadow-md shadow-indigo-100">
                <i class="fa-solid fa-user-plus"></i> Registrasi Siswa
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
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-2xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-id-card text-indigo-600"></i> Formulir Pendaftaran Anggota Siswa
        </h3>
        <form method="POST" action="/siswa/store" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">NIS (Nomor Induk Siswa)</label>
                <input type="text" name="nis" required placeholder="Masukkan NIS siswa"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Nama lengkap siswa"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    <option value="L">Laki-Laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Kelas / Tingkat</label>
                <input type="text" name="kelas" required placeholder="Contoh: 6A, 7E"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nomor Telepon/WA</label>
                <input type="text" name="no_telp" placeholder="Contoh: 0812xxxx"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Status Anggota</label>
                <select name="status" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    <option value="A">Aktif (Diberikan Hak Pinjam)</option>
                    <option value="N">Non-Aktif (Ditangguhkan)</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Alamat Tinggal</label>
                <textarea name="alamat" placeholder="Tuliskan alamat domisili lengkap siswa..." rows="2"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Foto Profil Siswa</label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all">
            </div>
            <div class="md:col-span-2 pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/siswa" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl text-sm hover:bg-indigo-700 transition-all shadow-md shadow-indigo-100">Daftarkan Anggota</button>
            </div>
        </form>
    </div>

    {{-- ==================== FORM EDIT ==================== --}}
    @elseif($mode == 'edit')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-2xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-user-pen text-amber-600"></i> Perbarui Profil Anggota Siswa
        </h3>
        <form method="POST" action="/siswa/update/{{ $edit->id_siswa }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">NIS (Nomor Induk Siswa)</label>
                <input type="text" name="nis" value="{{ $edit->nis }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $edit->nama }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    <option value="L" {{ $edit->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                    <option value="P" {{ $edit->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Kelas / Tingkat</label>
                <input type="text" name="kelas" value="{{ $edit->kelas }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nomor Telepon/WA</label>
                <input type="text" name="no_telp" value="{{ $edit->no_telp }}"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Status Anggota</label>
                <select name="status" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    <option value="A" {{ $edit->status == 'A' ? 'selected' : '' }}>Aktif</option>
                    <option value="N" {{ $edit->status == 'N' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Alamat Tinggal</label>
                <textarea name="alamat" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">{{ $edit->alamat }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Ubah Foto Profil</label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all">
                <p class="text-[11px] text-slate-400 mt-1.5 font-medium">*Biarkan kosong jika foto profil tidak ingin diubah.</p>
            </div>
            <div class="md:col-span-2 pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/siswa" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-amber-600 text-white font-semibold rounded-xl text-sm hover:bg-amber-700 transition-all shadow-md shadow-amber-100">Update Biodata</button>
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
                        <th class="px-6 py-4 text-center w-16">No</th>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">NIS</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Kontak / HP</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($data as $no => $row)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-center font-semibold text-slate-400">{{ $no+1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($row->foto && $row->foto != '-')
                                    <img src="{{ asset('uploads/siswa/'.$row->foto) }}" class="w-9 h-9 rounded-xl object-cover border border-slate-200 shadow-2xs">
                                @else
                                    <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 font-bold text-xs flex items-center justify-center border border-slate-200">
                                        {{ strtoupper(substr($row->nama, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <span class="font-bold text-slate-800 block line-clamp-1">{{ $row->nama }}</span>
                                    <span class="text-[11px] text-slate-400 font-medium">
                                        {{ $row->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-600 font-medium">{{ $row->nis }}</td>
                        <td class="px-6 py-4"><span class="font-medium text-slate-700">{{ $row->kelas }}</span></td>
                        <td class="px-6 py-4 text-xs text-slate-500">{{ $row->no_telp }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($row->status == 'A')
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 px-2 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wide">Aktif</span>
                            @else
                                <span class="bg-rose-50 text-rose-700 border border-rose-100 px-2 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wide">Skorsing</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="/siswa?mode=edit&id={{ $row->id_siswa }}" class="p-2 bg-amber-50 text-amber-600 rounded-xl border border-amber-100 hover:bg-amber-100 transition-colors" title="Ubah Biodata">
                                    <i class="fa-solid fa-user-gear text-xs"></i>
                                </a>
                                <a href="/siswa/delete/{{ $row->id_siswa }}" onclick="return confirm('Seluruh berkas foto profil dan catatan hak sirkulasi pinjam siswa ini akan ikut terhapus secara permanen. Lanjutkan?')" class="p-2 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 hover:bg-rose-100 transition-colors" title="Hapus Keanggotaan">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-medium">Belum ada siswa terdaftar sebagai member perpus.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection