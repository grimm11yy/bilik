@extends('layouts.app')
@section('title', 'Kamar ' . $kamar->noKamar)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Kamar {{ $kamar->noKamar }} @include('partials.badge-status', ['status' => $kamar->statusKamar])</h4>
    <div>
        <a href="{{ route('kamar.edit', $kamar) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Ubah</a>
        <a href="{{ route('kamar.index') }}" class="btn btn-light">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100 overflow-hidden">
            @include('partials.foto-kamar', ['kamar' => $kamar, 'kelas' => 'foto-detail'])
            <div class="card-body">
            <dl class="mb-0">
                <dt>Tipe</dt><dd>{{ $kamar->tipeKamar }}</dd>
                <dt>Harga per Bulan</dt><dd>@rupiah($kamar->hargaPerBulan)</dd>
                <dt>Fasilitas</dt>
                <dd class="mb-0">
                    @forelse ($kamar->fasilitas as $f)
                        <span class="badge text-bg-light border">{{ $f->namaFasilitas }}</span>
                    @empty
                        <span class="text-muted">-</span>
                    @endforelse
                </dd>
            </dl>
        </div></div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white"><strong>Riwayat Penyewaan</strong></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Penyewa</th><th>Masuk</th><th>Keluar</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($kamar->penyewaan->sortByDesc('tanggalMasuk') as $p)
                        <tr>
                            <td>{{ $p->penyewa->namaLengkap }}</td>
                            <td>{{ $p->tanggalMasuk->format('d/m/Y') }}</td>
                            <td>{{ $p->tanggalKeluar->format('d/m/Y') }}</td>
                            <td>@include('partials.badge-status', ['status' => $p->status])</td>
                            <td class="text-end"><a href="{{ route('penyewaan.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum pernah disewa.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
