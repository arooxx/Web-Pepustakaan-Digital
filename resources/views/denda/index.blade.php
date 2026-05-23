@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Manajemen Denda Keterlambatan</h2>
        <p class="text-sm text-slate-500">Kelola operasional pelunasan sanksi administrasi keterlambatan pengembalian koleksi buku siswa.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 p-4 rounded-xl text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 text-center w-16">No</th>
                        <th class="px-6 py-4">Informasi Siswa</th>
                        <th class="px-6 py-4">Buku yang Terlambat</th>
                        <th class="px-6 py-4">Kalkulasi Sanksi</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($data as $key => $row)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-center text-slate-400 font-semibold">{{ $key+1 }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-800 block">{{ $row->transaksi->siswa->nama ?? 'Anggota Terhapus' }}</span>
                            <span class="text-[11px] font-mono text-slate-400">NIS: {{ $row->transaksi->siswa->nis ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs truncate font-medium text-slate-600 text-xs">
                                @if($row->transaksi && $row->transaksi->detail)
                                    {{ $row->transaksi->detail->map(fn($d) => $d->buku->judul ?? '')->implode(', ') }}
                                @else
                                    -
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-rose-600 font-mono font-bold text-sm block">Rp {{ number_format($row->jumlah_denda, 0, ',', '.') }}</span>
                            <span class="text-[10px] text-slate-400 font-semibold">Tempo Seharusnya: {{ date('d/m/Y', strtotime($row->transaksi->tgl_kembali)) }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($row->status_bayar == 'B')
                                <span class="bg-rose-50 text-rose-700 border border-rose-100 px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider">Tunggakan</span>
                            @else
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider">Lunas</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($row->status_bayar == 'B')
                                <button onclick="triggerPaymentModal('{{ $row->id_denda }}', '{{ $row->transaksi->siswa->nama ?? '-' }}', '{{ $row->jumlah_denda }}')" 
                                        class="px-3 py-1.5 bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold rounded-xl hover:bg-amber-100 transition-colors flex items-center gap-1 mx-auto shadow-2xs">
                                    <i class="fa-solid fa-cash-register"></i> Bayar Denda
                                </button>
                            @else
                                <span class="text-xs text-slate-400 font-medium inline-flex items-center gap-1"><i class="fa-solid fa-circle-check text-emerald-500"></i> Terverifikasi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-medium">Bagus! Bersih dari segala catatan tunggakan denda siswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="paymentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 animate-fade-in">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden transform scale-95 transition-all duration-200" id="payModalBox">
        <div class="p-5 bg-amber-50 border-b border-amber-100 text-amber-800 font-bold text-sm flex items-center gap-2">
            <i class="fa-solid fa-money-bill-wave animate-bounce"></i> Loket Kasir Pembayaran Denda
        </div>
        <form id="paymentForm" method="POST" class="p-6 space-y-5">
            @csrf
            <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-2.5 text-xs text-slate-600">
                <div class="flex justify-between">
                    <span>Nama Pembayar (Siswa):</span>
                    <strong class="text-slate-800" id="paySiswa"></strong>
                </div>
                <div class="flex justify-between border-t border-slate-200/60 pt-2 text-sm">
                    <span class="font-medium text-slate-500">Total Tagihan Kas:</span>
                    <strong class="text-rose-600 font-mono text-base" id="payTotal"></strong>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">Metode Penerimaan</label>
                <select required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl font-medium text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Tunai">Tunai / Cash Fisik</option>
                </select>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closePaymentModal()" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-200 transition-all">Batal</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 shadow-md shadow-emerald-100 transition-all">Konfirmasi Lunas</button>
            </div>
        </form>
    </div>
</div>

<script>
    function triggerPaymentModal(idDenda, namaSiswa, nominal) {
        document.getElementById('paymentForm').setAttribute('action', `/denda/lunasi/${idDenda}`);
        document.getElementById('paySiswa').innerText = namaSiswa;
        
        // Format Rupiah di Client Side
        const formatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(nominal);
        document.getElementById('payTotal').innerText = formatted;

        document.getElementById('paymentModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('payModalBox').classList.remove('scale-95'), 10);
    }

    function closePaymentModal() {
        document.getElementById('payModalBox').classList.add('scale-95');
        setTimeout(() => document.getElementById('paymentModal').classList.add('hidden'), 150);
    }
</script>
@endsection