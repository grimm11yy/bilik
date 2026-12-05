@extends('layouts.app')
@section('title', 'Ubah Kamar')

@section('content')
<h4 class="mb-3">Ubah Kamar {{ $kamar->noKamar }}</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('kamar.update', $kamar) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('kamar._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('kamar.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
@endsection
