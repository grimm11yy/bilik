@extends('layouts.app')
@section('title', 'Data Fasilitas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Fasilitas</h4>
    <a href="{{ route('fasilitas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Fasilitas</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Kode</th><th>Nama Fasilitas</th><th>Dipakai di</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($fasilitas as $f)
                <tr>
                    <td class="fw-semibold">{{ $f->kodeFasilitas }}</td>
                    <td>{{ $f->namaFasilitas }}</td>
                    <td>{{ $f->kamar_count }} kamar</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('fasilitas.edit', $f) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        @include('partials.tombol-hapus', ['action' => route('fasilitas.destroy', $f), 'pesan' => "Hapus fasilitas {$f->namaFasilitas}? Fasilitas ini juga akan dilepas dari semua kamar."])
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data fasilitas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $fasilitas->links() }}</div>
@endsection
