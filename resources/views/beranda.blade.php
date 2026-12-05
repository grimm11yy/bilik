@extends('layouts.app')
@section('title', 'Kamar Tersedia')

@section('content')
<div class="hero-kayu p-4 p-md-5 mb-5">
    <h1 class="display-5 mb-3">Cari kamar kos tanpa harus bertanya dulu.</h1>
    <p class="lead mb-4 col-lg-8">Lihat kamar yang masih kosong beserta harga dan fasilitasnya, lalu ajukan sewa langsung dari Bilik.</p>
    @guest('penyewa')
        @guest('pemilik')
            <a href="{{ route('register') }}" class="btn btn-light btn-lg me-2"><i class="bi bi-person-plus"></i> Daftar Sekarang</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Login</a>
        @endguest
    @endguest
</div>

<h4 class="mb-3">Kamar tersedia ({{ $kamar->count() }})</h4>
<div class="row g-3">
    @forelse ($kamar as $k)
        <div class="col-sm-6 col-lg-4">
            <div class="card kartu-kamar h-100 overflow-hidden">
                @include('partials.foto-kamar', ['kamar' => $k, 'kelas' => 'foto-detail'])
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-1"><i class="bi bi-door-open" style="color:#8b5a2b"></i> Kamar {{ $k->noKamar }}</h5>
                        @include('partials.badge-status', ['status' => $k->statusKamar])
                    </div>
                    <div class="text-muted mb-2">{{ $k->tipeKamar }}</div>
                    <div class="fs-5 fw-semibold harga-kamar mb-2">@rupiah($k->hargaPerBulan)<small class="text-muted fs-6"> /bulan</small></div>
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
