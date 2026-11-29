@extends('layouts.app')
@section('title', 'Data Penyewa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Penyewa</h4>
    <a href="{{ route('penyewa.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Penyewa</a>
</div>

<div class="card">
    <div class="card-header bg-white">
        <form method="GET" class="d-flex gap-2" style="max-width:400px">
            <input type="search" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari nama atau NIK">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>NIK</th><th>Nama</th><th>L/P</th><th>No. Telepon</th><th>Username</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($penyewa as $p)
                <tr>
                    <td>{{ $p->nik }}</td>
                    <td>{{ $p->namaLengkap }}</td>
                    <td>{{ $p->jenisKelamin }}</td>
                    <td>{{ $p->noTelpon }}</td>
                    <td>{{ $p->username }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('penyewa.show', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('penyewa.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        @include('partials.tombol-hapus', ['action' => route('penyewa.destroy', $p), 'pesan' => "Hapus penyewa {$p->namaLengkap}?"])
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Data penyewa tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $penyewa->links() }}</div>
@endsection
