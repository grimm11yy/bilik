<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';
    protected $primaryKey = 'idPenyewaan';

    protected $fillable = [
        'nik', 'noKamar', 'idPemilik', 'tanggalSewa', 'tanggalMasuk',
        'lamaSewa', 'tanggalKeluar', 'totalBiaya', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggalSewa' => 'date',
            'tanggalMasuk' => 'date',
            'tanggalKeluar' => 'date',
        ];
    }

    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(Penyewa::class, 'nik', 'nik');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'noKamar', 'noKamar');
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'idPemilik', 'idPemilik');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'idPenyewaan', 'idPenyewaan');
    }

    /**
     * Mengisi tanggalKeluar dan totalBiaya berdasarkan kamar,
     * tanggal masuk, dan lama sewa (bulan).
     */
    public function hitungBiaya(Kamar $kamar): void
    {
        $this->tanggalKeluar = Carbon::parse($this->tanggalMasuk)->addMonthsNoOverflow((int) $this->lamaSewa);
        $this->totalBiaya = $kamar->hargaPerBulan * $this->lamaSewa;
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'warning',
            'dikonfirmasi' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }
}
