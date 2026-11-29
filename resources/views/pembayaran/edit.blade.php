@extends('layouts.app')
@section('title', 'Ubah Pembayaran')

@section('content')
<h4 class="mb-3">Ubah Pembayaran</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('pembayaran.update', $pembayaran) }}" novalidate>
        @csrf
        @method('PUT')
        @include('pembayaran._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
@endsection
