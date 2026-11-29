@extends('layouts.app')
@section('title', 'Ubah Penyewa')

@section('content')
<h4 class="mb-3">Ubah Data Penyewa</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('penyewa.update', $penyewa) }}" novalidate>
        @csrf
        @method('PUT')
        @include('penyewa._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('penyewa.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
@endsection
