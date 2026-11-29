<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'idPembayaran';

    protected $fillable = ['idPenyewaan', 'tanggalBayar', 'periodeBulan', 'jumlahBayar', 'metodeBayar', 'status'];

    protected function casts(): array
    {
        return ['tanggalBayar' => 'date'];
    }

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class, 'idPenyewaan', 'idPenyewaan');
    }
}
