@extends('layouts.app')
@section('title', $penyewa->namaLengkap)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $penyewa->namaLengkap }}</h4>
    <div>
        <a href="{{ route('penyewa.edit', $penyewa) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Ubah</a>
        <a href="{{ route('penyewa.index') }}" class="btn btn-light">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body">
            <dl class="mb-0">
                <dt>NIK</dt><dd>{{ $penyewa->nik }}</dd>
                <dt>Jenis Kelamin</dt><dd>{{ $penyewa->jenis_kelamin_text }}</dd>
                <dt>No. Telepon</dt><dd>{{ $penyewa->noTelpon }}</dd>
                <dt>Alamat Asal</dt><dd>{{ $penyewa->alamatAsal }}</dd>
                <dt>Username</dt><dd class="mb-0">{{ $penyewa->username }}</dd>
            </dl>
        </div></div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white"><strong>Riwayat Penyewaan</strong></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Kamar</th><th>Masa Sewa</th><th>Dibayar</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($penyewa->penyewaan->sortByDesc('tanggalMasuk') as $p)
                        <tr>
                            <td>{{ $p->noKamar }}</td>
                            <td>{{ $p->tanggalMasuk->format('d/m/Y') }} – {{ $p->tanggalKeluar->format('d/m/Y') }}</td>
                            <td>{{ $p->pembayaran->where('status', 'lunas')->count() }} / {{ $p->lamaSewa }} bulan</td>
                            <td>@include('partials.badge-status', ['status' => $p->status])</td>
                            <td class="text-end"><a href="{{ route('penyewaan.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada penyewaan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
