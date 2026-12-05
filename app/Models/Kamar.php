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

    protected $fillable = ['noKamar', 'tipeKamar', 'hargaPerBulan', 'statusKamar', 'foto'];

    // Folder penyimpanan foto, relatif terhadap folder public
    public const FOLDER_FOTO = 'uploads/kamar';

    // URL foto kamar, atau null jika belum ada foto
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset(self::FOLDER_FOTO.'/'.$this->foto) : null;
    }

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
