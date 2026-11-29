@extends('layouts.app')
@section('title', 'Tambah Penyewa')

@section('content')
<h4 class="mb-3">Tambah Penyewa</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('penyewa.store') }}" novalidate>
        @csrf
        @include('penyewa._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('penyewa.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
@endsection
