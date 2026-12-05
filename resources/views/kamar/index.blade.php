@extends('layouts.app')
@section('title', 'Data Kamar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Kamar</h4>
    <a href="{{ route('kamar.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kamar</a>
</div>

<div class="card">
    <div class="card-header bg-white">
        <div class="btn-group btn-group-sm">
            <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary {{ request('status') ? '' : 'active' }}">Semua</a>
            <a href="{{ route('kamar.index', ['status' => 'tersedia']) }}" class="btn btn-outline-secondary {{ request('status') === 'tersedia' ? 'active' : '' }}">Tersedia</a>
            <a href="{{ route('kamar.index', ['status' => 'terisi']) }}" class="btn btn-outline-secondary {{ request('status') === 'terisi' ? 'active' : '' }}">Terisi</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Foto</th><th>No. Kamar</th><th>Tipe</th><th>Harga/Bulan</th><th>Fasilitas</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($kamar as $k)
                <tr>
                    <td style="width: 84px">@include('partials.foto-kamar', ['kamar' => $k, 'kelas' => 'foto-thumb'])</td>
                    <td class="fw-semibold">{{ $k->noKamar }}</td>
                    <td>{{ $k->tipeKamar }}</td>
                    <td>@rupiah($k->hargaPerBulan)</td>
                    <td>
                        @foreach ($k->fasilitas as $f)
                            <span class="badge text-bg-light border">{{ $f->namaFasilitas }}</span>
                        @endforeach
                    </td>
                    <td>@include('partials.badge-status', ['status' => $k->statusKamar])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('kamar.show', $k) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('kamar.edit', $k) }}" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                        @include('partials.tombol-hapus', ['action' => route('kamar.destroy', $k), 'pesan' => "Hapus kamar {$k->noKamar}?"])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kamar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $kamar->links() }}</div>
@endsection
