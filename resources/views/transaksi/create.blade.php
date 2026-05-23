@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Sirkulasi Peminjaman Baru</h2>
            <p class="text-xs text-slate-500">Scan QR Code buku untuk menambahkan item ke dalam antrean peminjaman siswa.</p>
        </div>
        <a href="/transaksi" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-sm font-semibold hover:bg-slate-200 transition-all flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pilih Anggota Siswa</label>
                <form action="/transaksi/create" method="GET" id="formSiswa">
                    <select name="id_siswa" onchange="this.form.submit()" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 text-sm focus:outline-none">
                        <option value="">-- Cari NIS atau Nama Siswa --</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id_siswa }}" {{ request('id_siswa') == $s->id_siswa ? 'selected' : '' }}>
                                {{ $s->nis }} - {{ $s->nama }}
                            </option>
                        @endforeach
                    </select>
                </form>

                @if($siswa_pilih)
                <div class="mt-5 p-4 rounded-xl border {{ $sisa_kuota > 0 ? 'bg-indigo-50/50 border-indigo-100 text-indigo-900' : 'bg-rose-50 border-rose-100 text-rose-900' }}">
                    <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400">Hak Akses Anggota</p>
                    <h4 class="font-bold text-base mt-0.5">{{ $siswa_pilih->nama }}</h4>
                    <div class="mt-3 flex items-center justify-between text-xs font-medium">
                        <span>Sisa Kuota Peminjaman:</span>
                        <span class="px-2.5 py-1 rounded-md font-bold text-sm {{ $sisa_kuota > 0 ? 'bg-indigo-600 text-white' : 'bg-rose-600 text-white' }}">
                            {{ $sisa_kuota }} Buku
                        </span>
                    </div>
                </div>
                @endif
            </div>

            @if($siswa_pilih && $sisa_kuota > 0)
            <div class="bg-slate-900 p-5 rounded-2xl shadow-lg text-white">
                <div class="flex items-center gap-2 mb-3 text-sm font-bold tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <i class="fa-solid fa-camera"></i> Lensa Scanner QR-Buku
                </div>
                <div id="interactive-reader" class="rounded-xl overflow-hidden bg-black aspect-video"></div>
                <p class="text-center text-[10px] text-slate-400 mt-2.5 italic">Posisikan QR-Code buku tepat di tengah area bidik kamera</p>
            </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <form action="/transaksi/store" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col h-full min-h-[400px]">
                @csrf
                <input type="hidden" name="id_siswa" value="{{ request('id_siswa') }}">
                
                <div class="p-5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Buku Terpilih (Maksimal 3)</h3>
                    <span class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1 rounded-lg font-bold" id="counterIndicator">0 / {{ $sisa_kuota }}</span>
                </div>

                <div class="flex-1 p-6 relative">
                    <div id="placeholderEmpty" class="absolute inset-0 flex flex-col items-center justify-center bg-white p-6 z-10">
                        <div class="w-16 h-16 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center mb-3">
                            <i class="fa-solid fa-qrcode text-2xl"></i>
                        </div>
                        <p class="text-slate-400 text-sm font-medium">Antrean buku kosong. Silakan scan buku untuk memulai.</p>
                    </div>

                    <div class="space-y-3" id="basketContainer"></div>
                </div>

                <div class="p-5 bg-slate-50 border-t border-slate-100">
                    <button type="submit" id="submitActionBtn" disabled class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm shadow-md shadow-indigo-100 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                        Simpan Transaksi Peminjaman (Tempo Kembali Otomatis +14 Hari)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let registeredItems = new Set();
    const allocationLimit = {{ $sisa_kuota }};

    function handleScanSuccess(decodedText) {
        let cleanText = decodedText.trim(); 

        if (registeredItems.size >= allocationLimit) {
            alert("Batas maksimal kuota pinjam siswa telah terpenuhi!");
            return;
        }

        fetch(`/api/buku-lookup/${cleanText}`)
            .then(response => response.json())
            .then(res => {
                if(res.exists) {
                    if (registeredItems.has(res.data.id_buku)) {
                        alert("Buku '" + res.data.judul + "' sudah ada di dalam antrean peminjaman!");
                        return;
                    }
                    appendRowItem(res.data);
                } else {
                    alert(res.message || "Buku tidak valid atau stok kosong.");
                }
            })
            .catch(err => alert("Koneksi gagal membaca QR-Code buku perpustakaan."));
    }

    function appendRowItem(buku) {
        registeredItems.add(buku.id_buku);
        
        const markup = `
            <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-xl shadow-2xs animate-fade-in" id="item-row-${buku.id_buku}">
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-12 bg-indigo-600 text-white font-black text-xs flex items-center justify-center rounded-lg shadow-xs uppercase tracking-wide">QR</div>
                    <div>
                        <h5 class="font-bold text-slate-800 text-sm">${buku.judul}</h5>
                        <p class="text-xs text-slate-400 font-mono">Kode Buku: #${buku.id_buku} | Pengarang: ${buku.pengarang}</p>
                    </div>
                </div>
                <input type="hidden" name="id_buku[]" value="${buku.id_buku}">
                <button type="button" onclick="dropRowItem('${buku.id_buku}')" class="w-8 h-8 rounded-lg text-rose-500 hover:bg-rose-50 transition-colors flex items-center justify-center">
                    <i class="fa-solid fa-trash-can text-sm"></i>
                </button>
            </div>
        `;
        
        document.getElementById('basketContainer').insertAdjacentHTML('beforeend', markup);
        refreshUIState();
    }

    function dropRowItem(idBuku) {
        const itemRow = document.getElementById(`item-row-${idBuku}`);
        if (itemRow) {
            itemRow.remove();
        }
        
        registeredItems.delete(idBuku);
        refreshUIState();
    }

    function refreshUIState() {
        const placeholder = document.getElementById('placeholderEmpty');
        const totalBarisAktif = document.querySelectorAll('#basketContainer [id^="item-row-"]').length;

        if (totalBarisAktif > 0) {
            // Menggunakan utility 'hidden' Tailwind secara mutlak
            if (placeholder) placeholder.classList.add('hidden');
        } else {
            if (placeholder) placeholder.classList.remove('hidden');
            registeredItems.clear(); 
        }

        const counterIndicator = document.getElementById('counterIndicator');
        if (counterIndicator) {
            counterIndicator.innerText = `${totalBarisAktif} / ${allocationLimit}`;
        }

        const submitBtn = document.getElementById('submitActionBtn');
        if (submitBtn) {
            submitBtn.disabled = (totalBarisAktif === 0);
        }
    }

    @if($siswa_pilih && $sisa_kuota > 0)
        let scannerInst = new Html5QrcodeScanner("interactive-reader", { fps: 15, qrbox: 220 });
        scannerInst.render(handleScanSuccess);
    @endif
</script>
@endsection