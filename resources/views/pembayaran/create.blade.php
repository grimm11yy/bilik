@extends('layouts.app')
@section('title', 'Catat Pembayaran')

@section('content')
<h4 class="mb-3">Catat Pembayaran</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('pembayaran.store') }}" novalidate>
        @csrf
        @include('pembayaran._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
@endsection
