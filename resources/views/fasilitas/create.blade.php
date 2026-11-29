@extends('layouts.app')
@section('title', 'Tambah Fasilitas')

@section('content')
<h4 class="mb-3">Tambah Fasilitas</h4>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('fasilitas.store') }}" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Kode Fasilitas</label>
                <input type="text" class="form-control" value="{{ \App\Models\Fasilitas::kodeBerikutnya() }}" disabled>
                <div class="form-text">Dibuat otomatis.</div>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="namaFasilitas">Nama Fasilitas</label>
                <input type="text" id="namaFasilitas" name="namaFasilitas" value="{{ old('namaFasilitas') }}" placeholder="mis. AC, Kamar mandi dalam"
                       class="form-control @error('namaFasilitas') is-invalid @enderror">
                @error('namaFasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('fasilitas.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
@endsection
