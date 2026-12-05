# Bilik

Aplikasi web pengelolaan kos berbasis Laravel. Dibuat untuk Tugas Pengganti UTS mata kuliah Penerapan Teknologi Internet.

## Deskripsi

Calon penyewa kos biasanya harus datang atau bertanya satu per satu untuk tahu kamar mana yang masih kosong, berapa harganya, dan apa fasilitasnya. Di sisi pemilik, data kamar, penyewa, dan pembayaran bulanan sering masih dicatat manual sehingga mudah terlewat siapa yang belum bayar.

Bilik menyelesaikan dua hal itu:

- **Calon penyewa** bisa melihat kamar yang tersedia beserta harga dan fasilitasnya tanpa login, mendaftar akun, lalu mengajukan sewa langsung dari aplikasi.
- **Pemilik** mengelola data kamar, fasilitas, penyewa, pengajuan sewa, dan pembayaran di satu tempat, serta melihat ringkasan kondisi kos di dashboard.

## Fitur Utama

**Publik**
- Beranda berisi daftar kamar yang masih tersedia, lengkap dengan foto, harga, dan fasilitas.

**Autentikasi**
- Login dengan username dan password untuk dua jenis pengguna: pemilik dan penyewa.
- Registrasi akun untuk calon penyewa.
- Halaman privat hanya bisa dibuka setelah login, dan setiap halaman dibatasi sesuai peran.

**Pemilik**
- Dashboard: jumlah kamar kosong dan terisi, pengajuan baru, total pembayaran bulan ini, dan daftar penyewa yang belum membayar bulan ini.
- CRUD kamar, termasuk pengaturan fasilitas tiap kamar, unggah foto kamar (JPG, PNG, atau WebP, maksimal 2 MB), dan filter status.
- CRUD fasilitas, dengan kode fasilitas dibuat otomatis (F01, F02, ...).
- CRUD penyewa, dengan pencarian berdasarkan nama atau NIK.
- Pengelolaan penyewaan: konfirmasi, tolak, atau selesaikan masa sewa. Status kamar berubah otomatis.
- CRUD pembayaran per bulan, dengan filter periode dan pencegahan pembayaran ganda untuk periode yang sama.

**Penyewa**
- Dashboard berisi kamar yang sedang disewa, masa sewa, status pembayaran bulan ini, dan riwayat penyewaan.
- Mengajukan sewa kamar. Tanggal keluar dan total biaya dihitung otomatis.
- Melihat dan membatalkan pengajuan yang belum diproses.
- Mengubah profil sendiri.

## Database

| Tabel | Isi | Relasi |
|---|---|---|
| `pemilik` | Akun pemilik kos | Memproses banyak `penyewaan` |
| `penyewa` | Data dan akun penyewa (kunci: NIK) | Memiliki banyak `penyewaan` |
| `kamar` | Nomor, tipe, harga, status, dan foto kamar | Memiliki banyak `penyewaan`; banyak-ke-banyak dengan `fasilitas` |
| `fasilitas` | Kode dan nama fasilitas | Banyak-ke-banyak dengan `kamar` |
| `kamar_fasilitas` | Tabel penghubung kamar dan fasilitas | |
| `penyewaan` | Pengajuan dan masa sewa | Milik satu `penyewa` dan satu `kamar`; memiliki banyak `pembayaran` |
| `pembayaran` | Pembayaran per bulan | Milik satu `penyewaan` |

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL / MariaDB
- Blade dan Bootstrap 5 (dimuat dari CDN, jadi tidak perlu `npm install`)
- Bootstrap Icons

## Cara Menjalankan

Kebutuhan: PHP 8.3+, Composer, dan MySQL/MariaDB (misalnya lewat XAMPP atau Laragon).

1. Clone repository dan masuk ke foldernya.
   ```bash
   git clone https://github.com/grimm11yy/bilik.git
   cd bilik
   ```
2. Pasang dependensi PHP.
   ```bash
   composer install
   ```
3. Salin file konfigurasi dan buat application key.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database kosong bernama `bilik` di MySQL. Kalau username atau password MySQL berbeda dari `root` tanpa password, sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`.
5. Buat tabel dan isi data contoh.
   ```bash
   php artisan migrate --seed
   ```
   Cara ini juga memasang foto contoh pada kamar. Kalau lebih suka mengimpor file SQL, lihat bagian [Impor lewat file SQL](#impor-lewat-file-sql) di bawah dan lewati langkah ini.
6. Jalankan server.
   ```bash
   php artisan serve
   ```
7. Buka http://localhost:8000 di browser.

### Impor lewat file SQL

Struktur dan data contoh yang sama juga tersedia sebagai [database/bilik.sql](database/bilik.sql), untuk yang ingin mengimpor lewat phpMyAdmin atau MySQL tanpa menjalankan migration.

1. Impor file tersebut. File ini membuat database `bilik` sendiri, jadi tidak perlu membuat database kosong dulu.
   - phpMyAdmin: buka tab **Impor**, pilih `database/bilik.sql`, lalu jalankan.
   - Terminal: `mysql -u root < database/bilik.sql`
2. Salin foto contoh supaya tampil di aplikasi (file SQL hanya menyimpan nama filenya).
   ```bash
   mkdir -p public/uploads/kamar
   cp database/seeders/foto/*.jpg public/uploads/kamar/
   ```
   Di Windows PowerShell: `New-Item -ItemType Directory -Force public\uploads\kamar; Copy-Item database\seeders\foto\*.jpg public\uploads\kamar\`
3. Lanjutkan ke langkah 6 (jalankan server). Akun contohnya sama dengan di bawah.

### Akun contoh

Semua akun contoh dari seeder memakai password `password`.

| Peran | Username |
|---|---|
| Pemilik | `admin` |
| Penyewa | `budi`, `siti`, `rina` |

Seeder juga memasang foto contoh pada setiap kamar. Sumber dan lisensi fotonya ada di `database/seeders/foto/CREDITS.md`. Untuk kamar yang belum berfoto di database yang sudah ada, jalankan `php artisan db:seed --class=FotoKamarSeeder`.
