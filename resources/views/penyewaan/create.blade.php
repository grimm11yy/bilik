@extends('layouts.app')
@section('title', 'Ajukan Sewa')

@section('content')
<h4 class="mb-3">Ajukan Sewa Kamar</h4>

@if ($kamar->isEmpty())
    <div class="alert alert-info">Maaf, saat ini tidak ada kamar yang tersedia.</div>
@else
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('penyewaan.store') }}" novalidate>
        @csrf
        <label class="form-label">Pilih Kamar</label>
        @error('noKamar') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
        <div class="row g-2 mb-3">
            @foreach ($kamar as $k)
                <div class="col-md-6 col-lg-4">
                    <input type="radio" class="btn-check" name="noKamar" id="k{{ $k->noKamar }}" value="{{ $k->noKamar }}"
                           data-harga="{{ (int) $k->hargaPerBulan }}" @checked(old('noKamar', $dipilih) === $k->noKamar)>
                    <label class="btn btn-outline-primary w-100 text-start" for="k{{ $k->noKamar }}">
                        @include('partials.foto-kamar', ['kamar' => $k, 'kelas' => 'foto-pilih rounded mb-2'])
                        <strong>Kamar {{ $k->noKamar }}</strong> · {{ $k->tipeKamar }}<br>
                        <span>@rupiah($k->hargaPerBulan) /bulan</span><br>
                        <small>{{ $k->fasilitas->pluck('namaFasilitas')->join(', ') ?: 'Tanpa fasilitas tambahan' }}</small>
                    </label>
                </div>
            @endforeach
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="tanggalMasuk">Tanggal Masuk</label>
                <input type="date" id="tanggalMasuk" name="tanggalMasuk" min="{{ now()->toDateString() }}"
                       value="{{ old('tanggalMasuk', now()->toDateString()) }}"
                       class="form-control @error('tanggalMasuk') is-invalid @enderror">
                @error('tanggalMasuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="lamaSewa">Lama Sewa (bulan)</label>
                <input type="number" id="lamaSewa" name="lamaSewa" min="1" max="12" value="{{ old('lamaSewa', 1) }}"
                       class="form-control @error('lamaSewa') is-invalid @enderror">
                @error('lamaSewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="alert alert-light border mt-3 mb-0">
            Perkiraan total biaya: <strong id="perkiraan">-</strong>
            <div class="small text-muted">Total biaya dihitung ulang oleh sistem saat pengajuan disimpan.</div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Kirim Pengajuan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>

<script>
    // Menampilkan perkiraan total biaya = harga kamar x lama sewa
    function hitungPerkiraan() {
        const kamar = document.querySelector('input[name="noKamar"]:checked');
        const lama = parseInt(document.getElementById('lamaSewa').value) || 0;
        document.getElementById('perkiraan').textContent = kamar && lama > 0
            ? 'Rp ' + (kamar.dataset.harga * lama).toLocaleString('id-ID')
            : '-';
    }
    document.querySelectorAll('input[name="noKamar"], #lamaSewa').forEach(el => el.addEventListener('input', hitungPerkiraan));
    hitungPerkiraan();
</script>
@endif
@endsection
