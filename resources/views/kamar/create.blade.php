@extends('layouts.app')
@section('title', 'Tambah Kamar')

@section('content')
<h4 class="mb-3">Tambah Kamar</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('kamar.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('kamar._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('kamar.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
@endsection
