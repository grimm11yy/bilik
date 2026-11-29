{{-- Badge warna untuk status. Parameter: $status --}}
@php
    $warna = [
        'tersedia' => 'success', 'terisi' => 'secondary',
        'menunggu' => 'warning', 'dikonfirmasi' => 'success', 'ditolak' => 'danger', 'selesai' => 'secondary',
        'lunas' => 'success', 'belum lunas' => 'danger',
    ][$status] ?? 'light';
@endphp
<span class="badge text-bg-{{ $warna }} text-capitalize">{{ $status }}</span>
