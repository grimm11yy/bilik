{{--
    Field form data penyewa. Dipakai di: tambah/edit penyewa (pemilik),
    registrasi, dan profil penyewa.
    $penyewa = null untuk form tambah.
--}}
@php $edit = isset($penyewa); @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="nik">NIK</label>
        @if ($edit)
            <input type="text" id="nik" class="form-control" value="{{ $penyewa->nik }}" disabled>
            <div class="form-text">NIK tidak dapat diubah.</div>
        @else
            <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric"
                   class="form-control @error('nik') is-invalid @enderror" placeholder="16 digit NIK KTP">
            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @endif
    </div>
    <div class="col-md-6">
        <label class="form-label" for="namaLengkap">Nama Lengkap</label>
        <input type="text" id="namaLengkap" name="namaLengkap" value="{{ old('namaLengkap', $penyewa->namaLengkap ?? '') }}"
               class="form-control @error('namaLengkap') is-invalid @enderror">
        @error('namaLengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label d-block">Jenis Kelamin</label>
        @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $kode => $teks)
            <div class="form-check form-check-inline">
                <input class="form-check-input @error('jenisKelamin') is-invalid @enderror" type="radio" name="jenisKelamin"
                       id="jk{{ $kode }}" value="{{ $kode }}" @checked(old('jenisKelamin', $penyewa->jenisKelamin ?? '') === $kode)>
                <label class="form-check-label" for="jk{{ $kode }}">{{ $teks }}</label>
            </div>
        @endforeach
        @error('jenisKelamin') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="noTelpon">No. Telepon</label>
        <input type="text" id="noTelpon" name="noTelpon" value="{{ old('noTelpon', $penyewa->noTelpon ?? '') }}"
               class="form-control @error('noTelpon') is-invalid @enderror" placeholder="08xxxxxxxxxx">
        @error('noTelpon') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="alamatAsal">Alamat Asal</label>
        <textarea id="alamatAsal" name="alamatAsal" rows="2"
                  class="form-control @error('alamatAsal') is-invalid @enderror">{{ old('alamatAsal', $penyewa->alamatAsal ?? '') }}</textarea>
        @error('alamatAsal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12"><hr class="my-1"><h6 class="text-muted mb-0">Akun Login</h6></div>
    <div class="col-md-4">
        <label class="form-label" for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username', $penyewa->username ?? '') }}"
               class="form-control @error('username') is-invalid @enderror">
        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($edit) <div class="form-text">Kosongkan jika tidak ingin mengganti.</div> @endif
    </div>
    <div class="col-md-4">
        <label class="form-label" for="password_confirmation">Ulangi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
    </div>
</div>
