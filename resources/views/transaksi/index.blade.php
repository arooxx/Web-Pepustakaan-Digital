@extends('layouts.app')

@section('content')
<div class="space-y-6">
   <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Sirkulasi Buku Perpustakaan</h2>
            <p class="text-sm text-slate-500">Pantau aktivitas distribusi peminjaman, jatuh tempo, serta pengembalian buku.</p>
        </div>
        <div class="flex items-center gap-3 self-start sm:self-center">
            <a href="/transaksi/create" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-all flex items-center gap-2 shadow-md shadow-indigo-100">
                <i class="fa-solid fa-plus-circle"></i> Tambah Transaksi Pinjam
            </a>
            <a href="/transaksi/report" class="px-4 py-2.5 bg-slate-800 text-white rounded-xl text-sm font-semibold hover:bg-slate-900 transition-all flex items-center gap-2 shadow-md shadow-slate-100">
                <i class="fa-solid fa-print"></i> Menu Laporan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 p-4 rounded-xl text-sm flex items-center gap-2">
            <i class="fa-solid fa-check-circle"></i> <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 text-center w-16">ID</th>
                        <th class="px-6 py-4">Nama Siswa</th>
                        <th class="px-6 py-4">Jumlah Buku</th>
                        <th class="px-6 py-4">Tgl Pinjam</th>
                        <th class="px-6 py-4">Tgl Kembali</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($data as $row)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-400">#{{ $row->id_transaksi }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $row->siswa->nama ?? 'Anggota Terhapus' }}</td>
                        <td class="px-6 py-4 font-medium">{{ $row->detail->count() }} Buku</td>
                        <td class="px-6 py-4 text-slate-500 text-xs font-medium">{{ date('d M Y', strtotime($row->tanggal_pinjam)) }}</td>
                        <td class="px-6 py-4 text-slate-500 text-xs font-medium">{{ date('d M Y', strtotime($row->tgl_kembali)) }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($row->status == 'P')
                                <span class="bg-amber-50 text-amber-700 border border-amber-100 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wide">Dipinjam</span>
                            @else
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wide">Selesai</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openDetailModal('{{ $row->id_transaksi }}', '{{ $row->siswa->nama ?? 'Anggota Terhapus' }}', '{{ date('d M Y', strtotime($row->tanggal_pinjam)) }}', '{{ date('d M Y', strtotime($row->tgl_kembali)) }}', '{{ $row->status }}', {{ json_encode($row->detail->map(fn($d) => ['judul' => $d->buku->judul ?? 'Buku Terhapus', 'pengarang' => $d->buku->pengarang ?? '-'])) }})" 
                                        class="p-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition-all" title="Lihat Detail Buku">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </button>

                                @if($row->status == 'P')
                                <form action="/transaksi/kembali/{{ $row->id_transaksi }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian seluruh buku?')">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white font-bold text-xs rounded-lg hover:bg-emerald-700 transition-all flex items-center gap-1 shadow-xs">
                                        <i class="fa-solid fa-rotate-left"></i> Kembali
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-400 font-medium">Belum ada riwayat transaksi sirkulasi terekam.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 animate-fade-in">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden transform scale-95 transition-all duration-200" id="modalBox">
        <div class="p-5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
            <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-receipt text-indigo-600"></i> Rincian Lembar Transaksi <span id="modalId"></span>
            </h3>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4 text-xs border-b border-slate-100 pb-4">
                <div>
                    <p class="text-slate-400 font-semibold uppercase">Nama Anggota</p>
                    <p class="font-bold text-slate-800 text-sm mt-0.5" id="modalSiswa"></p>
                </div>
                <div>
                    <p class="text-slate-400 font-semibold uppercase">Status Sirkulasi</p>
                    <div class="mt-1" id="modalStatus"></div>
                </div>
                <div>
                    <p class="text-slate-400 font-semibold uppercase">Tanggal Pinjam</p>
                    <p class="font-semibold text-slate-700 mt-0.5" id="modalTglPinjam"></p>
                </div>
                <div>
                    <p class="text-slate-400 font-semibold uppercase">Batas Pengembalian</p>
                    <p class="font-semibold text-slate-700 mt-0.5" id="modalTglKembali"></p>
                </div>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Daftar Koleksi Buku Terkait</p>
                <div class="space-y-2 max-h-48 overflow-y-auto" id="modalBukuList">
                    </div>
            </div>
        </div>
        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-300 transition-all">Tutup Pratinjau</button>
        </div>
    </div>
</div>

<script>
    function openDetailModal(id, siswa, tglPinjam, tglKembali, status, bukuArray) {
        document.getElementById('modalId').innerText = `#${id}`;
        document.getElementById('modalSiswa').innerText = siswa;
        document.getElementById('modalTglPinjam').innerText = tglPinjam;
        document.getElementById('modalTglKembali').innerText = tglKembali;
        
        const statusBox = document.getElementById('modalStatus');
        if(status === 'P') {
            statusBox.innerHTML = `<span class="bg-amber-50 text-amber-700 border border-amber-100 px-2 py-0.5 rounded text-[11px] font-bold uppercase">Dipinjam</span>`;
        } else {
            statusBox.innerHTML = `<span class="bg-emerald-50 text-emerald-700 border border-emerald-100 px-2 py-0.5 rounded text-[11px] font-bold uppercase">Selesai</span>`;
        }

        const containerBuku = document.getElementById('modalBukuList');
        containerBuku.innerHTML = '';
        bukuArray.forEach(buku => {
            containerBuku.innerHTML += `
                <div class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-100 rounded-xl">
                    <div class="w-7 h-9 bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs rounded shadow-2xs">B</div>
                    <div>
                        <h5 class="text-xs font-bold text-slate-800 line-clamp-1">${buku.judul}</h5>
                        <p class="text-[10px] text-slate-400 font-medium">Karya: ${buku.pengarang}</p>
                    </div>
                </div>
            `;
        });

        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        setTimeout(() => document.getElementById('modalBox').classList.remove('scale-95'), 10);
    }

    function closeDetailModal() {
        document.getElementById('modalBox').classList.add('scale-95');
        setTimeout(() => document.getElementById('detailModal').classList.add('hidden'), 150);
    }
</script>
@endsection