# LUMINA — Sistem Manajemen Tugas Mahasiswa

LUMINA adalah aplikasi web untuk membantu mahasiswa mengatur tugas dari berbagai mata kuliah dalam satu tempat. Setiap tugas bisa dicatat bersama tenggat, prioritas, dan status pengerjaan. Mahasiswa juga bisa menyimpan instruksi dosen di deskripsi, menambahkan catatan pribadi, dan menyertakan tautan ke materi atau dokumen tugas.

Dashboard menampilkan ringkasan progres, daftar tugas membantu menemukan tugas berdasarkan nama, dan kalender memperlihatkan tenggat dalam tampilan bulanan atau mingguan. Setiap akun punya daftar tugas sendiri.

## Fitur

| Fitur | Kegunaan |
| --- | --- |
| Registrasi, login, dan logout | Membuat akun dan mengakses daftar tugas pribadi. |
| Dashboard | Melihat ringkasan progres dan membuka tugas yang masih aktif. |
| Daftar tugas | Menambah tugas, mencari berdasarkan nama, dan membuka detail tugas. |
| Detail tugas | Melihat tenggat, prioritas, status, deskripsi, catatan, dan tautan, serta menandai tugas selesai. |
| Kalender | Melihat tugas berdasarkan tanggal tenggat dalam tampilan bulanan atau mingguan. |

## Teknologi

- Laravel 12 dan PHP 8.2 atau lebih baru
- Blade, Tailwind CSS 4, dan Vite 7
- MySQL atau MariaDB untuk database lokal
- PHPUnit dan SQLite dalam memori untuk pengujian yang memakai database

## Instalasi lokal

Siapkan PHP 8.2+, Composer, Node.js 22.12+ pada lini 22 atau versi LTS yang lebih baru, npm, dan MySQL atau MariaDB. Kalau memakai XAMPP, nyalakan layanan MySQL. Jalankan semua perintah dari folder proyek yang berisi file `artisan`.

### 1. Pasang dependensi PHP dan buat konfigurasi lokal

```cmd
composer install
copy .env.example .env
php artisan key:generate
```

Perintah `copy` di atas untuk Windows CMD. Di macOS atau Linux, gunakan `cp .env.example .env`. Kalau proyek lokal sudah punya `.env` dan `APP_KEY`, lewati langkah menyalin file dan membuat key. Setiap pengguna menyimpan konfigurasinya sendiri di `.env`. Repositori menyediakan `.env.example` sebagai template.

### 2. Siapkan database

Buat database `praktikum_paw` lewat phpMyAdmin atau klien MySQL. Sesuaikan pengaturan di `.env` dengan database lokalmu. Berikut contoh untuk XAMPP yang memakai akun `root` tanpa kata sandi.

```dotenv
APP_ENV=local
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=praktikum_paw
DB_USERNAME=root
DB_PASSWORD=
```

Setelah menyimpan `.env`, jalankan:

```cmd
php artisan config:clear
php artisan migrate
```

### 3. Build aset dan jalankan aplikasi

```cmd
npm ci --include=dev
npm run build
php artisan serve
```

Buka <http://127.0.0.1:8000>. Daftarkan akun, login, lalu pilih **New Task** di Dashboard. Untuk mengecek hasilnya, buka detail tugas dari **All Tasks** atau lihat tenggatnya di **Calendar**.

## Setelah `git pull`

- Kalau ada migrasi baru, jalankan `php artisan migrate`.
- Kalau `composer.lock` berubah, jalankan `composer install` sebelum migrasi.
- Kalau `package-lock.json` berubah, jalankan `npm ci --include=dev`.
- Kalau aset frontend berubah, jalankan `npm run build` lagi.

## Pengujian

```cmd
php artisan test
```

Aktifkan ekstensi PHP `pdo_sqlite` agar pengujian yang menggunakan database bisa berjalan. Tes alur tugas mencakup akses sebelum login, penyimpanan detail, akses oleh pemilik tugas, dan penandaan tugas selesai.