{{-- Field form kamar. $kamar = null untuk form tambah. --}}
@php
    $edit = isset($kamar);
    $fasilitasDipilih = old('fasilitas', $edit ? $kamar->fasilitas->pluck('kodeFasilitas')->all() : []);
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="noKamar">No. Kamar</label>
        @if ($edit)
            <input type="text" id="noKamar" class="form-control" value="{{ $kamar->noKamar }}" disabled>
        @else
            <input type="text" id="noKamar" name="noKamar" value="{{ old('noKamar') }}" placeholder="mis. A01"
                   class="form-control @error('noKamar') is-invalid @enderror">
            @error('noKamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @endif
    </div>
    <div class="col-md-8">
        <label class="form-label" for="tipeKamar">Tipe Kamar</label>
        <input type="text" id="tipeKamar" name="tipeKamar" value="{{ old('tipeKamar', $kamar->tipeKamar ?? '') }}"
               class="form-control @error('tipeKamar') is-invalid @enderror" placeholder="mis. Standar, Deluxe" list="daftarTipe">
        <datalist id="daftarTipe"><option value="Standar"><option value="Deluxe"><option value="VIP"></datalist>
        @error('tipeKamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="hargaPerBulan">Harga per Bulan (Rp)</label>
        <input type="number" id="hargaPerBulan" name="hargaPerBulan" min="0" step="1000"
               value="{{ old('hargaPerBulan', isset($kamar) ? (int) $kamar->hargaPerBulan : '') }}"
               class="form-control @error('hargaPerBulan') is-invalid @enderror">
        @error('hargaPerBulan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="statusKamar">Status</label>
        <select id="statusKamar" name="statusKamar" class="form-select @error('statusKamar') is-invalid @enderror">
            @foreach (['tersedia' => 'Tersedia', 'terisi' => 'Terisi'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(old('statusKamar', $kamar->statusKamar ?? 'tersedia') === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        @error('statusKamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="foto">Foto Kamar</label>
        <div class="row g-3 align-items-start">
            @if ($edit)
                <div class="col-sm-4 col-md-3">
                    @include('partials.foto-kamar', ['kamar' => $kamar, 'kelas' => 'rounded'])
                    @if ($kamar->foto)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1">
                            <label class="form-check-label small" for="hapus_foto">Hapus foto ini</label>
                        </div>
                    @endif
                </div>
            @endif
            <div class="col">
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('foto') is-invalid @enderror">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Format JPG, PNG, atau WebP, maksimal 2 MB.{{ $edit ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</div>
                <img id="previewFoto" class="foto-kamar rounded mt-2 d-none" style="max-width: 260px" alt="Pratinjau foto">
            </div>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label d-block">Fasilitas</label>
        @forelse ($fasilitas as $f)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="fasilitas[]" id="f{{ $f->kodeFasilitas }}"
                       value="{{ $f->kodeFasilitas }}" @checked(in_array($f->kodeFasilitas, $fasilitasDipilih))>
                <label class="form-check-label" for="f{{ $f->kodeFasilitas }}">{{ $f->namaFasilitas }}</label>
            </div>
        @empty
            <div class="text-muted small">Belum ada data fasilitas. <a href="{{ route('fasilitas.create') }}">Tambah fasilitas</a></div>
        @endforelse
        @error('fasilitas.*') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>

<script>
    // Pratinjau foto yang baru dipilih sebelum disimpan
    document.getElementById('foto').addEventListener('change', function () {
        const pratinjau = document.getElementById('previewFoto');
        const file = this.files[0];
        if (file) {
            pratinjau.src = URL.createObjectURL(file);
            pratinjau.classList.remove('d-none');
        } else {
            pratinjau.classList.add('d-none');
        }
    });
</script>
