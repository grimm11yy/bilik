<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

// Pemilik dipakai sebagai user untuk guard "pemilik"
class Pemilik extends Authenticatable
{
    protected $table = 'pemilik';
    protected $primaryKey = 'idPemilik';

    protected $fillable = ['namaLengkap', 'noTelpon', 'username', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function penyewaan(): HasMany
    {
        return $this->hasMany(Penyewaan::class, 'idPemilik', 'idPemilik');
    }
}
