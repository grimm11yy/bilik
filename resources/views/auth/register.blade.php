@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <h4>Daftar Akun Penyewa</h4>
                <p class="text-muted">Isi data diri untuk dapat mengajukan sewa kamar.</p>

                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    @include('penyewa._form')
                    <div class="mt-4 d-flex justify-content-between align-items-center">
                        <a href="{{ route('login') }}">Sudah punya akun? Login</a>
                        <button class="btn btn-primary">Daftar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
