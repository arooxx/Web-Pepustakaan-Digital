@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Koleksi Buku</h2>
            <p class="text-sm text-slate-500">Kelola informasi buku, sinkronisasi nomor ISBN, lokasi rak, dan data QR Code.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/buku" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-table text-indigo-600"></i> Lihat Data
            </a>
            <a href="/buku?mode=create" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-all flex items-center gap-2 shadow-md shadow-indigo-100">
                <i class="fa-solid fa-plus"></i> Tambah Buku
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 p-4 rounded-xl text-sm flex items-center gap-3 shadow-xs animate-fade-in">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ==================== MODE CREATE ==================== --}}
    @if($mode == 'create')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-3xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-file-circle-plus text-indigo-600"></i> Formulir Tambah Buku Baru
        </h3>

        <form method="POST" action="/buku/store" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">ID Buku</label>
                <input type="text" name="id_buku" required placeholder="Contoh: BK-001"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nomor ISBN</label>
                <input type="text" name="isbn" id="isbn" required placeholder="Masukkan 13 digit ISBN"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div class="md:col-span-2 flex flex-col items-center justify-center p-4 bg-slate-50 border border-dashed border-slate-200 rounded-2xl min-h-[120px]">
                <p class="text-xs text-slate-400 font-medium mb-2">Live Preview QR Code (Otomatis dari ISBN)</p>
                <div id="previewQR" class="bg-white p-2 rounded-lg shadow-xs"></div>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Judul Buku</label>
                <input type="text" name="judul" required placeholder="Masukkan judul lengkap buku"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Pengarang</label>
                <input type="text" name="pengarang" required placeholder="Nama penulis / penyusun"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Penerbit</label>
                <input type="text" name="penerbit" required placeholder="Nama perusahaan penerbit"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" required placeholder="Contoh: 2024"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Jumlah Stok</label>
                <input type="number" name="stok" required placeholder="Contoh: 15"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Penempatan Rak</label>
                <select name="id_rak" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    @foreach($rak as $r)
                        <option value="{{ $r->id_rak }}">
                            {{ $r->nama_rak }} ({{ $r->lokasi }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Kategori Buku</label>
                <select name="id_kategori" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    @foreach($kategori as $k)
                        <option value="{{ $k->id_kategori }}">
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/buku" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl text-sm hover:bg-indigo-700 shadow-md shadow-indigo-100 transition-all">Simpan Buku</button>
            </div>
        </form>
    </div>

    {{-- ==================== MODE EDIT ==================== --}}
    @elseif($mode == 'edit')
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs max-w-3xl">
        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i class="fa-solid fa-pen-to-square text-amber-600"></i> Ubah Data Buku
        </h3>

        <form method="POST" action="/buku/update/{{ $edit->id_buku }}" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">ID Buku (Kunci Utama)</label>
                <input type="text" disabled value="{{ $edit->id_buku }}" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-400 text-sm cursor-not-allowed">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nomor ISBN</label>
                <input type="text" name="isbn" id="isbn" value="{{ $edit->isbn }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div class="md:col-span-2 flex flex-col items-center justify-center p-4 bg-slate-50 border border-dashed border-slate-200 rounded-2xl min-h-[120px]">
                <p class="text-xs text-slate-400 font-medium mb-2">Live Preview QR Code</p>
                <div id="previewQR" class="bg-white p-2 rounded-lg shadow-xs"></div>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Judul Buku</label>
                <input type="text" name="judul" value="{{ $edit->judul }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Nama Pengarang</label>
                <input type="text" name="pengarang" value="{{ $edit->pengarang }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Penerbit</label>
                <input type="text" name="penerbit" value="{{ $edit->penerbit }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ $edit->tahun_terbit }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Jumlah Stok</label>
                <input type="number" name="stok" value="{{ $edit->stok }}" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Penempatan Rak</label>
                <select name="id_rak" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    @foreach($rak as $r)
                        <option value="{{ $r->id_rak }}" {{ $edit->id_rak == $r->id_rak ? 'selected' : '' }}>
                            {{ $r->nama_rak }} ({{ $r->lokasi }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Kategori Buku</label>
                <select name="id_kategori" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm">
                    @foreach($kategori as $k)
                        <option value="{{ $k->id_kategori }}" {{ $edit->id_kategori == $k->id_kategori ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="/buku" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-amber-600 text-white font-semibold rounded-xl text-sm hover:bg-amber-700 shadow-md shadow-amber-100 transition-all">Update Buku</button>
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
                        <th class="px-6 py-4">ID Buku</th>
                        <th class="px-6 py-4">Judul & Pengarang</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4 text-center">Stok</th>
                        <th class="px-6 py-4">Lokasi Rak</th>
                        <th class="px-6 py-4 text-center">Berkas QR</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @foreach($data as $no => $row)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-center font-semibold text-slate-400">{{ $no+1 }}</td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-700 font-bold">{{ $row->id_buku }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800 text-base">{{ $row->judul }}</div>
                            <div class="text-xs text-indigo-600 font-medium mt-0.5"><i class="fa-solid fa-pen-nib text-[10px]"></i> {{ $row->pengarang }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs font-medium">
                                {{ $row->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-bold">
                                {{ $row->stok }} eks
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-700"><i class="fa-solid fa-box text-slate-400 mr-1 text-xs"></i> {{ $row->rak->nama_rak ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-block p-1 bg-white border border-slate-200 rounded-lg shadow-xs hover:scale-105 transition-transform">
                                <img src="{{ asset('qr/'.$row->qr) }}" width="50" class="rounded">
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="/buku?mode=edit&id={{ $row->id_buku }}" class="p-2 bg-amber-50 text-amber-600 rounded-xl border border-amber-100 hover:bg-amber-100 transition-colors" title="Ubah Data">
                                    <i class="fa-solid fa-pencil text-xs"></i>
                                </a>
                                <a href="/buku/delete/{{ $row->id_buku }}" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')" class="p-2 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 hover:bg-rose-100 transition-colors" title="Hapus Buku">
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

{{-- ==================== SCRIPT QR CODE GENERATOR ==================== --}}
<script>
let isbnInput = document.getElementById('isbn');
let preview = document.getElementById('previewQR');

if (isbnInput) {
    function tampilQR(isbn) {
        if (isbn.length > 3) {
            preview.innerHTML = '<img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=' + isbn + '" class="animate-pulse">';
            // Menghilangkan efek pulse setelah selesai load gambar
            let img = preview.querySelector('img');
            img.onload = function() { this.classList.remove('animate-pulse'); }
        } else {
            preview.innerHTML = '<span class="text-xs text-slate-400">Menunggu nomor ISBN...</span>';
        }
    }

    isbnInput.addEventListener('keyup', function() {
        tampilQR(this.value);
    });

    tampilQR(isbnInput.value);
}
</script>
@endsection