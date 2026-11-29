@extends('layouts.app')
@section('title', 'Kamar Tersedia')

@section('content')
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="fw-bold">Cari kamar kos tanpa harus bertanya dulu.</h1>
    <p class="lead text-muted mb-0">Lihat kamar yang masih kosong beserta harga dan fasilitasnya, lalu ajukan sewa langsung dari Bilik.</p>
</div>

<h5 class="mb-3">Kamar tersedia ({{ $kamar->count() }})</h5>
<div class="row g-3">
    @forelse ($kamar as $k)
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-1">Kamar {{ $k->noKamar }}</h5>
                        @include('partials.badge-status', ['status' => $k->statusKamar])
                    </div>
                    <div class="text-muted mb-2">{{ $k->tipeKamar }}</div>
                    <div class="fs-5 fw-semibold text-primary mb-2">@rupiah($k->hargaPerBulan)<small class="text-muted fs-6"> /bulan</small></div>
                    @foreach ($k->fasilitas as $f)
                        <span class="badge text-bg-light border">{{ $f->namaFasilitas }}</span>
                    @endforeach
                </div>
                <div class="card-footer bg-white border-0">
                    @auth('penyewa')
                        <a href="{{ route('penyewaan.create', ['kamar' => $k->noKamar]) }}" class="btn btn-primary btn-sm w-100">Ajukan Sewa</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">Login untuk mengajukan sewa</a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada kamar yang tersedia saat ini.</div></div>
    @endforelse
</div>
@endsection
