<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'noKamar';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['noKamar', 'tipeKamar', 'hargaPerBulan', 'statusKamar'];

    // Relasi M:N lewat tabel kamar_fasilitas
    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(Fasilitas::class, 'kamar_fasilitas', 'noKamar', 'kodeFasilitas');
    }

    public function penyewaan(): HasMany
    {
        return $this->hasMany(Penyewaan::class, 'noKamar', 'noKamar');
    }
}
