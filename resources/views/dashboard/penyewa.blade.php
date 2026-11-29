@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h4 class="mb-1">Halo, {{ $penyewa->namaLengkap }}</h4>
<p class="text-muted">Selamat datang di Bilik.</p>

@if ($aktif)
    <div class="card mb-4 border-start border-success border-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-key"></i> Kamar Anda: {{ $aktif->noKamar }} <small class="text-muted">({{ $aktif->kamar->tipeKamar }})</small></h5>
            <div class="row">
                <div class="col-md-4">Masa sewa: {{ $aktif->tanggalMasuk->format('d/m/Y') }} s.d. {{ $aktif->tanggalKeluar->format('d/m/Y') }}</div>
                <div class="col-md-4">Harga: @rupiah($aktif->kamar->hargaPerBulan) /bulan</div>
                <div class="col-md-4">
                    Bulan ini:
                    @if ($aktif->pembayaran->where('periodeBulan', now()->format('Y-m'))->where('status', 'lunas')->isNotEmpty())
                        <span class="badge text-bg-success">Sudah dibayar</span>
                    @else
                        <span class="badge text-bg-danger">Belum dibayar</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-info d-flex justify-content-between align-items-center">
        <span>Anda belum memiliki kamar aktif.</span>
        <a href="{{ route('penyewaan.create') }}" class="btn btn-primary btn-sm">Ajukan Sewa Kamar</a>
    </div>
@endif

<div class="card">
    <div class="card-header bg-white"><strong>Riwayat Penyewaan</strong></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Kamar</th><th>Tgl Masuk</th><th>Lama</th><th>Total Biaya</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($penyewaan as $p)
                <tr>
                    <td>{{ $p->noKamar }}</td>
                    <td>{{ $p->tanggalMasuk->format('d/m/Y') }}</td>
                    <td>{{ $p->lamaSewa }} bulan</td>
                    <td>@rupiah($p->totalBiaya)</td>
                    <td>@include('partials.badge-status', ['status' => $p->status])</td>
                    <td class="text-end"><a href="{{ route('penyewaan.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada penyewaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
