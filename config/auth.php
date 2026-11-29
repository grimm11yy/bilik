<?php

use App\Models\Pemilik;
use App\Models\Penyewa;

return [

    /*
    | Aplikasi Bilik memakai dua guard: "pemilik" dan "penyewa".
    | Masing-masing memakai tabelnya sendiri (tidak ada tabel users).
    */

    'defaults' => [
        'guard' => 'penyewa',
        'passwords' => 'penyewa',
    ],

    'guards' => [
        'pemilik' => [
            'driver' => 'session',
            'provider' => 'pemilik',
        ],
        'penyewa' => [
            'driver' => 'session',
            'provider' => 'penyewa',
        ],
    ],

    'providers' => [
        'pemilik' => [
            'driver' => 'eloquent',
            'model' => Pemilik::class,
        ],
        'penyewa' => [
            'driver' => 'eloquent',
            'model' => Penyewa::class,
        ],
    ],

    'passwords' => [
        'penyewa' => [
            'provider' => 'penyewa',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
