{{-- Foto kamar, atau placeholder jika belum ada foto. Parameter: $kamar, $kelas (opsional) --}}
@if ($kamar->fotoUrl)
    <img src="{{ $kamar->fotoUrl }}" alt="Foto kamar {{ $kamar->noKamar }}" class="foto-kamar {{ $kelas ?? '' }}" loading="lazy">
@else
    <div class="foto-kamar foto-kosong {{ $kelas ?? '' }}" role="img" aria-label="Belum ada foto"><i class="bi bi-image"></i></div>
@endif
