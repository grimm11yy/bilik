{{-- Field form pembayaran. $pembayaran = null untuk form tambah. --}}
@php $idDipilih = (string) old('idPenyewaan', $pembayaran->idPenyewaan ?? ($dipilih ?? '')); @endphp

<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="idPenyewaan">Penyewaan</label>
        <select id="idPenyewaan" name="idPenyewaan" class="form-select @error('idPenyewaan') is-invalid @enderror">
            <option value="">-- Pilih penyewa & kamar --</option>
            @foreach ($daftarPenyewaan as $p)
                <option value="{{ $p->idPenyewaan }}" data-harga="{{ (int) $p->kamar->hargaPerBulan }}"
                        @selected($idDipilih === (string) $p->idPenyewaan)>
                    #{{ $p->idPenyewaan }} · {{ $p->penyewa->namaLengkap }} · Kamar {{ $p->noKamar }}
                    ({{ $p->tanggalMasuk->format('m/Y') }} – {{ $p->tanggalKeluar->format('m/Y') }}){{ $p->status === 'selesai' ? ' [selesai]' : '' }}
                </option>
            @endforeach
        </select>
        @error('idPenyewaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="periodeBulan">Periode Bulan</label>
        <input type="month" id="periodeBulan" name="periodeBulan" value="{{ old('periodeBulan', $pembayaran->periodeBulan ?? now()->format('Y-m')) }}"
               class="form-control @error('periodeBulan') is-invalid @enderror">
        @error('periodeBulan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="tanggalBayar">Tanggal Bayar</label>
        <input type="date" id="tanggalBayar" name="tanggalBayar" max="{{ now()->toDateString() }}"
               value="{{ old('tanggalBayar', isset($pembayaran) ? $pembayaran->tanggalBayar->toDateString() : now()->toDateString()) }}"
               class="form-control @error('tanggalBayar') is-invalid @enderror">
        @error('tanggalBayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="jumlahBayar">Jumlah Bayar (Rp)</label>
        <input type="number" id="jumlahBayar" name="jumlahBayar" min="1" step="1000"
               value="{{ old('jumlahBayar', isset($pembayaran) ? (int) $pembayaran->jumlahBayar : '') }}"
               class="form-control @error('jumlahBayar') is-invalid @enderror">
        @error('jumlahBayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="metodeBayar">Metode Bayar</label>
        <select id="metodeBayar" name="metodeBayar" class="form-select @error('metodeBayar') is-invalid @enderror">
            @foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(old('metodeBayar', $pembayaran->metodeBayar ?? 'tunai') === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        @error('metodeBayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['lunas' => 'Lunas', 'belum lunas' => 'Belum Lunas'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(old('status', $pembayaran->status ?? 'lunas') === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<script>
    // Isi otomatis jumlah bayar dengan harga kamar per bulan jika masih kosong
    document.getElementById('idPenyewaan').addEventListener('change', function () {
        const jumlah = document.getElementById('jumlahBayar');
        const harga = this.selectedOptions[0]?.dataset.harga;
        if (harga && !jumlah.value) jumlah.value = harga;
    });
</script>
