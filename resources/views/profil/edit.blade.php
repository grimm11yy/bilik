@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<h4 class="mb-3">Profil Saya</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('profil.update') }}" novalidate>
        @csrf
        @method('PUT')
        @include('penyewa._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan Profil</button>
        </div>
    </form>
</div></div>
@endsection
