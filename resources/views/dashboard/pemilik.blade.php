@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h4 class="mb-1">Dashboard Pemilik</h4>
<p class="text-muted">Ringkasan periode {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}</p>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <a href="{{ route('kamar.index', ['status' => 'tersedia']) }}" class="text-decoration-none">
            <div class="card text-bg-success h-100"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Kamar Kosong</div><div class="fs-2 fw-bold">{{ $kamarTersedia }}</div></div>
                <i class="bi bi-door-open stat-icon"></i>
            </div></div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a href="{{ route('kamar.index', ['status' => 'terisi']) }}" class="text-decoration-none">
            <div class="card text-bg-secondary h-100"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Kamar Terisi</div><div class="fs-2 fw-bold">{{ $kamarTerisi }}</div></div>
                <i class="bi bi-door-closed stat-icon"></i>
            </div></div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a href="{{ route('penyewaan.index', ['status' => 'menunggu']) }}" class="text-decoration-none">
            <div class="card text-bg-warning h-100"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Pengajuan Baru</div><div class="fs-2 fw-bold">{{ $pengajuanBaru }}</div></div>
                <i class="bi bi-envelope-paper stat-icon"></i>
            </div></div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a href="{{ route('pembayaran.index', ['periode' => $periode]) }}" class="text-decoration-none">
            <div class="card text-bg-primary h-100"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Pembayaran Bulan Ini ({{ $jumlahBayarBulanIni }})</div><div class="fs-4 fw-bold">@rupiah($totalBulanIni)</div></div>
                <i class="bi bi-cash-coin stat-icon"></i>
            </div></div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong><i class="bi bi-exclamation-circle text-danger"></i> Penyewa yang belum membayar bulan ini</strong>
        <span class="badge text-bg-danger">{{ $belumBayar->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Penyewa</th><th>Kamar</th><th>No. Telepon</th><th>Harga/Bulan</th><th></th></tr></thead>
            <tbody>
            @forelse ($belumBayar as $p)
                <tr>
                    <td>{{ $p->penyewa->namaLengkap }}</td>
                    <td>{{ $p->noKamar }}</td>
                    <td>{{ $p->penyewa->noTelpon }}</td>
                    <td>@rupiah($p->kamar->hargaPerBulan)</td>
                    <td class="text-end">
                        <a href="{{ route('pembayaran.create', ['penyewaan' => $p->idPenyewaan]) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus"></i> Catat Bayar
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Semua penyewa aktif sudah membayar bulan ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
