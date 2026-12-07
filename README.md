# Sistem Informasi Inventaris Barang Laboratorium

Projek Akhir **Pemrograman Web 2 (22TIF0433)** — S1 Teknik Informatika, Universitas Pamulang.
Judul nomor 2: Sistem Informasi Inventaris Barang Kampus/Lab.

| | |
|---|---|
| Nama | Muhammad Nashrul Husaini |
| NIM | 231011400869 |
| Kelas | 07TPLP021 |
| Dosen pengampu | Jaka Sutresna, S.Kom., M.Kom. |
| Repositori | https://github.com/nayrinn/inventaris-lab |

## Deskripsi Aplikasi

Aplikasi web berbasis Laravel untuk mencatat aset laboratorium: data barang, lokasi, kondisi,
mutasi barang, dan peminjaman, lengkap dengan perhitungan stok tersedia otomatis serta laporan
PDF dan Excel. Pengguna dibedakan menjadi dua role: **admin** dan **laboran**.

### Fitur

- **Autentikasi**: login, logout, registrasi (otomatis role laboran), reset kata sandi, profil.
- **Dashboard** per role (statistik stok, peminjaman terbaru, distribusi kondisi).
- **Data barang** (admin): CRUD, pencarian, filter lokasi/kondisi, foto, riwayat peminjaman dan mutasi.
- **Data lokasi dan kondisi** (admin): CRUD; tidak bisa dihapus bila masih dipakai barang.
- **Mutasi barang** (admin): pindah lokasi dan/atau ubah kondisi dengan riwayat (lokasi asal/tujuan,
  kondisi lama/baru, tanggal, petugas). Ditolak bila barang sedang dipinjam atau tidak ada perubahan.
- **Peminjaman**: laboran mengajukan; admin mencatat, menandai dikembalikan, atau membatalkan.
  Jumlah tidak boleh melebihi stok tersedia; peminjaman lewat tenggat ditandai Terlambat.
- **Laporan** (admin): ringkasan inventaris; ekspor inventaris, peminjaman, dan mutasi ke PDF dan Excel.

### Teknologi

PHP 8.x, Laravel 10, MySQL/MariaDB, Laravel Breeze (autentikasi), Blade + Tailwind CSS + Alpine.js (Vite),
barryvdh/laravel-dompdf, maatwebsite/excel, Git/GitHub.

## Langkah Instalasi

**Prasyarat:** PHP 8.4 dengan ekstensi mbstring, xml, zip, gd, pdo_mysql (`composer.lock` memakai paket yang
mensyaratkan PHP 8.4.1 atau lebih), Composer, Node.js + npm, serta MySQL atau MariaDB.

```bash
git clone https://[URL repositori GitHub].git
cd inventaris-lab

composer install
cp .env.example .env
php artisan key:generate
```

Buat basis data kosong, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`:

```bash
mysql -u root -p -e "CREATE DATABASE inventaris_lab"
```

```bash
# contoh isi .env
# DB_DATABASE=inventaris_lab
# DB_USERNAME=root
# DB_PASSWORD=

php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

> Gunakan `php artisan migrate:fresh --seed` untuk mengulang dari awal. Nama tabel memakai bahasa Indonesia:
> `pengguna`, `lokasi`, `kondisi`, `barang`, `peminjaman`, `mutasi`.

## Akun Login Contoh

Kata sandi semua akun: `password`

| Role | Nama | Email |
|---|---|---|
| Admin | Admin Inventaris | admin@inventaris.test |
| Laboran | Budi Santoso | budi@inventaris.test |
| Laboran | Siti Rahayu | siti@inventaris.test |

## Data Awal (Seeder)

3 pengguna, 5 lokasi, 4 kondisi, 12 jenis barang, 4 contoh peminjaman, dan 2 contoh mutasi.

## Penggunaan AI

Sesuai ketentuan tugas: DeepSeek digunakan untuk membantu debugging dan penulisan kode; Claude (Anthropic)
digunakan untuk analisis kode, penyusunan laporan dan slide, pengujian, perbaikan satu kesalahan kode,
pembuatan modul mutasi, dan penyesuaian nama tabel. Rincian ada pada laporan Bab V.
