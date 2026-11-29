@extends('layouts.app')
@section('title', 'Data Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Pembayaran</h4>
    <a href="{{ route('pembayaran.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat Pembayaran</a>
</div>

<div class="card">
    <div class="card-header bg-white">
        <form method="GET" class="d-flex gap-2 align-items-center" style="max-width:400px">
            <label for="periode" class="small text-nowrap">Periode</label>
            <input type="month" id="periode" name="periode" value="{{ request('periode') }}" class="form-control form-control-sm">
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
            @if (request('periode')) <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-link">Reset</a> @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Periode</th><th>Penyewa</th><th>Kamar</th><th>Tanggal Bayar</th><th>Jumlah</th><th>Metode</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($pembayaran as $b)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $b->periodeBulan)->translatedFormat('M Y') }}</td>
                    <td><a href="{{ route('penyewaan.show', $b->idPenyewaan) }}">{{ $b->penyewaan->penyewa->namaLengkap }}</a></td>
                    <td>{{ $b->penyewaan->noKamar }}</td>
                    <td>{{ $b->tanggalBayar->format('d/m/Y') }}</td>
                    <td>@rupiah($b->jumlahBayar)</td>
                    <td class="text-capitalize">{{ $b->metodeBayar }}</td>
                    <td>@include('partials.badge-status', ['status' => $b->status])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pembayaran.edit', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        @include('partials.tombol-hapus', ['action' => route('pembayaran.destroy', $b), 'pesan' => 'Hapus data pembayaran ini?'])
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $pembayaran->links() }}</div>
@endsection
