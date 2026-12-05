<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Memasang foto contoh (ilustrasi) pada kamar.
 * File gambar ada di database/seeders/foto dan namanya sama dengan nomor kamar (A01.jpg, dst).
 * Kamar yang sudah punya foto dilewati, jadi aman dijalankan ulang:
 *   php artisan db:seed --class=FotoKamarSeeder
 */
class FotoKamarSeeder extends Seeder
{
    public function run(): void
    {
        $tujuan = public_path(Kamar::FOLDER_FOTO);
        File::ensureDirectoryExists($tujuan);

        foreach (File::glob(database_path('seeders/foto/*.jpg')) as $sumber) {
            $kamar = Kamar::find(pathinfo($sumber, PATHINFO_FILENAME));

            if (! $kamar || $kamar->foto) {
                continue;
            }

            $nama = Str::uuid().'.jpg';
            File::copy($sumber, $tujuan.DIRECTORY_SEPARATOR.$nama);
            $kamar->update(['foto' => $nama]);
        }
    }
}
