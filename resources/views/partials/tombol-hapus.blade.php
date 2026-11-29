{{-- Tombol hapus dengan konfirmasi. Parameter: $action (url), $label (opsional), $pesan (opsional) --}}
<form method="POST" action="{{ $action }}" class="d-inline"
      onsubmit="return confirm('{{ $pesan ?? 'Yakin ingin menghapus data ini?' }}')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
        <i class="bi bi-trash"></i> {{ $label ?? '' }}
    </button>
</form>
