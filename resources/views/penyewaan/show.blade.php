@extends('layouts.app')
@section('title', 'Penyewaan #' . $penyewaan->idPenyewaan)

@php $isPemilik = Auth::guard('pemilik')->check(); @endphp

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Penyewaan #{{ $penyewaan->idPenyewaan }} @include('partials.badge-status', ['status' => $penyewaan->status])</h4>
    <div class="d-flex gap-1">
        @if ($isPemilik)
            @if ($penyewaan->status === 'menunggu')
                <form method="POST" action="{{ route('penyewaan.konfirmasi', $penyewaan) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-success"><i class="bi bi-check-lg"></i> Konfirmasi</button>
                </form>
                <form method="POST" action="{{ route('penyewaan.tolak', $penyewaan) }}" onsubmit="return confirm('Tolak pengajuan ini?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-danger"><i class="bi bi-x-lg"></i> Tolak</button>
                </form>
            @elseif ($penyewaan->status === 'dikonfirmasi')
                <a href="{{ route('pembayaran.create', ['penyewaan' => $penyewaan->idPenyewaan]) }}" class="btn btn-primary"><i class="bi bi-cash"></i> Catat Pembayaran</a>
                <form method="POST" action="{{ route('penyewaan.selesai', $penyewaan) }}" onsubmit="return confirm('Akhiri masa sewa? Kamar akan kembali tersedia.')">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-secondary"><i class="bi bi-flag"></i> Selesaikan</button>
                </form>
            @endif
            @include('partials.tombol-hapus', ['action' => route('penyewaan.destroy', $penyewaan), 'label' => 'Hapus', 'pesan' => 'Hapus data penyewaan ini beserta pembayarannya?'])
        @elseif ($penyewaan->status === 'menunggu')
            @include('partials.tombol-hapus', ['action' => route('penyewaan.destroy', $penyewaan), 'label' => 'Batalkan Pengajuan', 'pesan' => 'Batalkan pengajuan sewa ini?'])
        @endif
        <a href="{{ route('penyewaan.index') }}" class="btn btn-light">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <h6 class="text-muted">Detail Sewa</h6>
            <table class="table table-sm mb-0">
                <tr><th style="width:40%">Kamar</th><td>{{ $penyewaan->noKamar }} ({{ $penyewaan->kamar->tipeKamar }})</td></tr>
                <tr><th>Fasilitas</th><td>{{ $penyewaan->kamar->fasilitas->pluck('namaFasilitas')->join(', ') ?: '-' }}</td></tr>
                <tr><th>Tanggal Pengajuan</th><td>{{ $penyewaan->tanggalSewa->translatedFormat('d F Y') }}</td></tr>
                <tr><th>Tanggal Masuk</th><td>{{ $penyewaan->tanggalMasuk->translatedFormat('d F Y') }}</td></tr>
                <tr><th>Tanggal Keluar</th><td>{{ $penyewaan->tanggalKeluar->translatedFormat('d F Y') }}</td></tr>
                <tr><th>Lama Sewa</th><td>{{ $penyewaan->lamaSewa }} bulan</td></tr>
                <tr><th>Total Biaya</th><td class="fw-bold">@rupiah($penyewaan->totalBiaya)</td></tr>
                <tr><th>Diproses oleh</th><td>{{ $penyewaan->pemilik->namaLengkap ?? '-' }}</td></tr>
            </table>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <h6 class="text-muted">Penyewa</h6>
            <table class="table table-sm mb-0">
                <tr><th style="width:40%">Nama</th><td>{{ $penyewaan->penyewa->namaLengkap }}</td></tr>
                <tr><th>NIK</th><td>{{ $penyewaan->penyewa->nik }}</td></tr>
                <tr><th>Jenis Kelamin</th><td>{{ $penyewaan->penyewa->jenis_kelamin_text }}</td></tr>
                <tr><th>No. Telepon</th><td>{{ $penyewaan->penyewa->noTelpon }}</td></tr>
                <tr><th>Alamat Asal</th><td>{{ $penyewaan->penyewa->alamatAsal }}</td></tr>
            </table>
        </div></div>
    </div>

    <div class="col-12">
        <div class="card">
            @php $totalDibayar = $penyewaan->pembayaran->where('status', 'lunas')->sum('jumlahBayar'); @endphp
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>Pembayaran</strong>
                <span>Dibayar: @rupiah($totalDibayar) dari @rupiah($penyewaan->totalBiaya)</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Periode</th><th>Tanggal Bayar</th><th>Jumlah</th><th>Metode</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($penyewaan->pembayaran as $b)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $b->periodeBulan)->translatedFormat('F Y') }}</td>
                            <td>{{ $b->tanggalBayar->format('d/m/Y') }}</td>
                            <td>@rupiah($b->jumlahBayar)</td>
                            <td class="text-capitalize">{{ $b->metodeBayar }}</td>
                            <td>@include('partials.badge-status', ['status' => $b->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
