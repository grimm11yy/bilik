@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $isPemilik = Auth::guard('pemilik')->check();
    $pengguna = $isPemilik ? Auth::guard('pemilik')->user() : Auth::guard('penyewa')->user();
@endphp
<div class="card"><div class="card-body">
    <h4 class="mb-1">Halo, {{ $pengguna->namaLengkap }}</h4>
    <p class="text-muted mb-0">Anda login sebagai {{ $isPemilik ? 'pemilik' : 'penyewa' }}.</p>
</div></div>
@endsection
