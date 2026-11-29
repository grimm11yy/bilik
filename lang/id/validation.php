<?php

// Pesan validasi berbahasa Indonesia (hanya aturan yang dipakai aplikasi ini)
return [
    'after_or_equal' => ':Attribute minimal tanggal :date.',
    'alpha_dash' => ':Attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'array' => ':Attribute tidak valid.',
    'before_or_equal' => ':Attribute tidak boleh melewati tanggal :date.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'date_format' => 'Format :attribute harus :format.',
    'digits' => ':Attribute harus :digits digit angka.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'password' => [
        'min' => ':Attribute minimal :min karakter.',
    ],
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',

    'custom' => [
        'noTelpon' => ['regex' => 'No. telepon harus diawali 08 dan berisi 10–13 digit.'],
        'periodeBulan' => ['unique' => 'Pembayaran untuk periode ini sudah dicatat.'],
    ],

    'attributes' => [
        'nik' => 'NIK',
        'namaLengkap' => 'nama lengkap',
        'jenisKelamin' => 'jenis kelamin',
        'noTelpon' => 'no. telepon',
        'alamatAsal' => 'alamat asal',
        'username' => 'username',
        'password' => 'password',
        'noKamar' => 'nomor kamar',
        'tipeKamar' => 'tipe kamar',
        'hargaPerBulan' => 'harga per bulan',
        'statusKamar' => 'status kamar',
        'kodeFasilitas' => 'kode fasilitas',
        'namaFasilitas' => 'nama fasilitas',
        'tanggalMasuk' => 'tanggal masuk',
        'lamaSewa' => 'lama sewa',
        'idPenyewaan' => 'penyewaan',
        'tanggalBayar' => 'tanggal bayar',
        'periodeBulan' => 'periode bulan',
        'jumlahBayar' => 'jumlah bayar',
        'metodeBayar' => 'metode bayar',
        'status' => 'status',
    ],
];
