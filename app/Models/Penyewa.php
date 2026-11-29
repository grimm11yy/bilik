<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

// Penyewa dipakai sebagai user untuk guard "penyewa"
class Penyewa extends Authenticatable
{
    protected $table = 'penyewa';
    protected $primaryKey = 'nik';
    public $incrementing = false;   // primary key berupa NIK, bukan auto increment
    protected $keyType = 'string';

    protected $fillable = ['nik', 'namaLengkap', 'jenisKelamin', 'noTelpon', 'alamatAsal', 'username', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function penyewaan(): HasMany
    {
        return $this->hasMany(Penyewaan::class, 'nik', 'nik');
    }

    public function getJenisKelaminTextAttribute(): string
    {
        return $this->jenisKelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}
