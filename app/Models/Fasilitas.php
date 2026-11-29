<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'kodeFasilitas';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kodeFasilitas', 'namaFasilitas'];

    /**
     * Kode berikutnya dengan format F01, F02, ... berdasarkan angka terbesar yang ada.
     */
    public static function kodeBerikutnya(): string
    {
        $terakhir = static::query()->pluck('kodeFasilitas')
            ->map(fn ($kode) => (int) preg_replace('/\D/', '', $kode))
            ->max() ?? 0;

        return 'F' . str_pad((string) ($terakhir + 1), 2, '0', STR_PAD_LEFT);
    }

    public function kamar(): BelongsToMany
    {
        return $this->belongsToMany(Kamar::class, 'kamar_fasilitas', 'kodeFasilitas', 'noKamar');
    }
}
