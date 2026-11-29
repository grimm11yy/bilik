@extends('layouts.app')
@section('title', 'Penyewaan')

@php $isPemilik = Auth::guard('pemilik')->check(); @endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $isPemilik ? 'Data Penyewaan' : 'Penyewaan Saya' }}</h4>
    @unless ($isPemilik)
        <a href="{{ route('penyewaan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Ajukan Sewa</a>
    @endunless
</div>

<div class="card">
    <div class="card-header bg-white">
        <div class="btn-group btn-group-sm flex-wrap">
            <a href="{{ route('penyewaan.index') }}" class="btn btn-outline-secondary {{ request('status') ? '' : 'active' }}">Semua</a>
            @foreach (['menunggu', 'dikonfirmasi', 'ditolak', 'selesai'] as $s)
                <a href="{{ route('penyewaan.index', ['status' => $s]) }}" class="btn btn-outline-secondary text-capitalize {{ request('status') === $s ? 'active' : '' }}">{{ $s }}</a>
            @endforeach
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    @if ($isPemilik) <th>Penyewa</th> @endif
                    <th>Kamar</th><th>Tgl Pengajuan</th><th>Masa Sewa</th><th>Total Biaya</th><th>Status</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($penyewaan as $p)
                <tr>
                    <td>{{ $p->idPenyewaan }}</td>
                    @if ($isPemilik) <td>{{ $p->penyewa->namaLengkap }}</td> @endif
                    <td>{{ $p->noKamar }}</td>
                    <td>{{ $p->tanggalSewa->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggalMasuk->format('d/m/Y') }} – {{ $p->tanggalKeluar->format('d/m/Y') }}<br><small class="text-muted">{{ $p->lamaSewa }} bulan</small></td>
                    <td>@rupiah($p->totalBiaya)</td>
                    <td>@include('partials.badge-status', ['status' => $p->status])</td>
                    <td class="text-end text-nowrap">
                        @if ($isPemilik && $p->status === 'menunggu')
                            <form method="POST" action="{{ route('penyewaan.konfirmasi', $p) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success" title="Konfirmasi"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="POST" action="{{ route('penyewaan.tolak', $p) }}" class="d-inline" onsubmit="return confirm('Tolak pengajuan ini?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endif
                        <a href="{{ route('penyewaan.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data penyewaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $penyewaan->links() }}</div>
@endsection
