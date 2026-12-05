<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pemilik;
use App\Models\Penyewa;
use App\Models\Penyewaan;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk mencoba aplikasi.
 * Akun login (password semua akun contoh: password):
 *   - pemilik : admin
 *   - penyewa : budi, siti, rina
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pemilik = Pemilik::create([
            'namaLengkap' => 'Pak Haryanto',
            'noTelpon' => '081234567890',
            'username' => 'admin',
            'password' => 'password',
        ]);

        $fasilitas = collect([
            ['F01', 'AC'],
            ['F02', 'Kamar mandi dalam'],
            ['F03', 'Wi-Fi'],
            ['F04', 'Kasur & lemari'],
            ['F05', 'Meja belajar'],
            ['F06', 'Water heater'],
        ])->map(fn ($f) => Fasilitas::create(['kodeFasilitas' => $f[0], 'namaFasilitas' => $f[1]]));

        $daftarKamar = [
            ['A01', 'Standar', 800000, ['F03', 'F04']],
            ['A02', 'Standar', 800000, ['F03', 'F04']],
            ['A03', 'Standar', 850000, ['F03', 'F04', 'F05']],
            ['B01', 'Deluxe', 1200000, ['F01', 'F02', 'F03', 'F04']],
            ['B02', 'Deluxe', 1200000, ['F01', 'F02', 'F03', 'F04']],
            ['C01', 'VIP', 1750000, ['F01', 'F02', 'F03', 'F04', 'F05', 'F06']],
        ];
        foreach ($daftarKamar as [$no, $tipe, $harga, $fas]) {
            Kamar::create(['noKamar' => $no, 'tipeKamar' => $tipe, 'hargaPerBulan' => $harga])
                ->fasilitas()->sync($fas);
        }
        $this->call(FotoKamarSeeder::class);

        $budi = Penyewa::create([
            'nik' => '3273010101020001', 'namaLengkap' => 'Budi Santoso', 'jenisKelamin' => 'L',
            'noTelpon' => '081311112222', 'alamatAsal' => 'Jl. Merdeka No. 10, Garut',
            'username' => 'budi', 'password' => 'password',
        ]);
        $siti = Penyewa::create([
            'nik' => '3273014505030002', 'namaLengkap' => 'Siti Aminah', 'jenisKelamin' => 'P',
            'noTelpon' => '085722223333', 'alamatAsal' => 'Jl. Pahlawan No. 5, Tasikmalaya',
            'username' => 'siti', 'password' => 'password',
        ]);
        $rina = Penyewa::create([
            'nik' => '3273016607040003', 'namaLengkap' => 'Rina Kartika', 'jenisKelamin' => 'P',
            'noTelpon' => '089633334444', 'alamatAsal' => 'Jl. Sudirman No. 21, Cirebon',
            'username' => 'rina', 'password' => 'password',
        ]);

        $bulanIni = now()->startOfMonth();

        // Budi: sudah menempati B01 sejak 2 bulan lalu, sudah bayar sampai bulan ini
        $sewaBudi = $this->buatPenyewaan($budi, 'B01', $bulanIni->copy()->subMonths(2), 6, 'dikonfirmasi', $pemilik);
        foreach ([2, 1, 0] as $mundur) {
            $periode = $bulanIni->copy()->subMonths($mundur);
            Pembayaran::create([
                'idPenyewaan' => $sewaBudi->idPenyewaan,
                'tanggalBayar' => $mundur === 0 ? now()->toDateString() : $periode->copy()->addDays(2),
                'periodeBulan' => $periode->format('Y-m'),
                'jumlahBayar' => 1200000,
                'metodeBayar' => 'transfer',
                'status' => 'lunas',
            ]);
        }

        // Siti: menempati A01, bulan ini belum bayar (muncul di dashboard)
        $sewaSiti = $this->buatPenyewaan($siti, 'A01', $bulanIni->copy()->subMonth(), 3, 'dikonfirmasi', $pemilik);
        Pembayaran::create([
            'idPenyewaan' => $sewaSiti->idPenyewaan,
            'tanggalBayar' => $bulanIni->copy()->subMonth()->addDays(1),
            'periodeBulan' => $bulanIni->copy()->subMonth()->format('Y-m'),
            'jumlahBayar' => 800000,
            'metodeBayar' => 'tunai',
            'status' => 'lunas',
        ]);

        // Rina: baru mengajukan C01, menunggu konfirmasi pemilik
        $this->buatPenyewaan($rina, 'C01', now()->addWeek(), 12, 'menunggu');
    }

    private function buatPenyewaan(Penyewa $penyewa, string $noKamar, $tanggalMasuk, int $lama, string $status, ?Pemilik $pemilik = null): Penyewaan
    {
        $kamar = Kamar::find($noKamar);

        $penyewaan = new Penyewaan([
            'nik' => $penyewa->nik,
            'noKamar' => $noKamar,
            'idPemilik' => $pemilik?->idPemilik,
            'tanggalSewa' => $tanggalMasuk->copy()->subDays(5)->min(now())->toDateString(),
            'tanggalMasuk' => $tanggalMasuk->toDateString(),
            'lamaSewa' => $lama,
            'status' => $status,
        ]);
        $penyewaan->hitungBiaya($kamar);
        $penyewaan->save();

        if ($status === 'dikonfirmasi') {
            $kamar->update(['statusKamar' => 'terisi']);
        }

        return $penyewaan;
    }
}
